<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Contingência depois de um .env exposto.
 * Recifra o que a APP_KEY protege, invalida sessões e troca segredos que a própria app emite.
 * Não escreve segredos em log.
 */
class ExposedSecretRotation
{
    public function __construct(private SettingService $settings) {}

    /** @return array{sessions: int, resets: int, remember_tokens: int} */
    public function invalidateAuthentication(): array
    {
        return [
            'sessions' => DB::table('sessions')->delete(),
            'resets' => DB::table('password_reset_tokens')->delete(),
            'remember_tokens' => DB::table('users')->whereNotNull('remember_token')->update([
                'remember_token' => null,
            ]),
        ];
    }

    public function matchingAdmin(string $plainPassword): ?User
    {
        if ($plainPassword === '') {
            return null;
        }

        return User::query()
            ->where('is_admin', true)
            ->where('is_active', true)
            ->get()
            ->first(fn (User $user) => password_verify($plainPassword, (string) $user->password));
    }

    public function replacePassword(User $user, string $newPlain): void
    {
        $user->forceFill([
            'password' => $newPlain,
            'remember_token' => null,
        ])->save();
    }

    public function rotateWebhookSecret(): string
    {
        $secret = Str::random(48);
        $this->settings->putSecret('telegram_webhook_secret', $secret);
        config(['services.telegram.webhook_secret' => $secret]);

        return $secret;
    }

    public function restoreWebhookSecret(?string $previous): void
    {
        if ($previous === null || $previous === '') {
            $this->settings->forgetSecret('telegram_webhook_secret');
            config(['services.telegram.webhook_secret' => null]);

            return;
        }

        $this->settings->putSecret('telegram_webhook_secret', $previous);
        config(['services.telegram.webhook_secret' => $previous]);
    }

    /**
     * Revoga o refresh token na Google e apaga a cópia cifrada.
     *
     * @return 'absent'|'revoked'|'failed'
     */
    public function revokeGoogleRefreshToken(): string
    {
        $token = $this->settings->getSecret('google_refresh_token');
        if (! is_string($token) || $token === '') {
            return 'absent';
        }

        try {
            $response = Http::asForm()
                ->timeout(15)
                ->post('https://oauth2.googleapis.com/revoke', ['token' => $token]);
        } catch (\Throwable) {
            return 'failed';
        }

        if (! $response->successful()) {
            return 'failed';
        }

        $this->settings->forgetSecret('google_refresh_token');

        return 'revoked';
    }

    /**
     * Nova APP_KEY. Os ciphertext passam a ser inúteis com a chave antiga.
     * Quem chama é responsável por gravar a chave no .env que o PHP de produção lê.
     */
    public function reencryptUnderNewKey(string $encodedKey): void
    {
        $cipher = (string) config('app.cipher', 'aes-256-cbc');
        $plainSecrets = $this->decryptStoredSecrets();
        $totp = $this->decryptTotpSecrets();

        $previous = app('encrypter');
        $next = new Encrypter($this->rawKey($encodedKey), $cipher);

        DB::beginTransaction();
        try {
            $this->useEncrypter($next);
            config(['app.key' => $encodedKey, 'app.previous_keys' => []]);

            foreach ($plainSecrets as $key => $value) {
                $this->settings->putSecret($key, $value);
            }

            // Update direto: hidratar o model tentaria decifrar o ciphertext antigo com a chave nova.
            foreach ($totp as $id => $secret) {
                User::query()->whereKey($id)->update([
                    'totp_secret' => $next->encryptString($secret),
                ]);
            }

            foreach ($plainSecrets as $key => $value) {
                if ($this->settings->getSecret($key) !== $value) {
                    throw new RuntimeException('A recifragem de '.$key.' não fechou.');
                }
            }

            foreach ($totp as $id => $secret) {
                $stored = DB::table('users')->where('id', $id)->value('totp_secret');
                if ($next->decryptString((string) $stored) !== $secret) {
                    throw new RuntimeException('A recifragem do TOTP não fechou.');
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->useEncrypter($previous);
            throw $e;
        }
    }

    public static function generateAppKey(): string
    {
        return 'base64:'.base64_encode(random_bytes(32));
    }

    public static function generatePassword(): string
    {
        $alphabet = 'abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $length = strlen($alphabet);
        $password = '';
        for ($i = 0; $i < 24; $i++) {
            $password .= $alphabet[random_int(0, $length - 1)];
        }

        return $password;
    }

    /**
     * @param  array<string, string>  $assignments
     */
    public function updateEnvFile(string $path, array $assignments): void
    {
        $contents = (string) file_get_contents($path);

        foreach ($assignments as $key => $value) {
            $line = $key.'='.$value;
            $pattern = '/^'.preg_quote($key, '/').'=.*$/m';
            if (preg_match($pattern, $contents) === 1) {
                $replaced = preg_replace($pattern, $line, $contents, 1);
                $contents = is_string($replaced) ? $replaced : $contents;
            } else {
                $contents = rtrim($contents, "\n")."\n".$line."\n";
            }
        }

        if (file_put_contents($path, $contents) === false) {
            throw new RuntimeException('Não foi possível atualizar o ficheiro de ambiente.');
        }
    }

    /**
     * @return array<string, string>
     */
    public function readEnvFile(string $path): array
    {
        $values = [];
        $lines = file($path, FILE_IGNORE_NEW_LINES);
        if ($lines === false) {
            return $values;
        }

        foreach ($lines as $line) {
            $trim = ltrim($line);
            if ($trim === '' || str_starts_with($trim, '#') || ! str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $value = trim($value);
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"'))
                || (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }

            $values[trim($key)] = $value;
        }

        return $values;
    }

    /** @return array<string, string> */
    private function decryptStoredSecrets(): array
    {
        $plain = [];

        $rows = Setting::query()->whereIn('key', SettingService::SECRET_KEYS)->get(['key', 'value']);
        foreach ($rows as $row) {
            if (! is_string($row->value) || $row->value === '') {
                continue;
            }

            try {
                $plain[(string) $row->key] = Crypt::decryptString($row->value);
            } catch (DecryptException) {
                throw new RuntimeException('Não foi possível decifrar '.$row->key.' com a APP_KEY atual.');
            }
        }

        return $plain;
    }

    /** @return array<int, string> */
    private function decryptTotpSecrets(): array
    {
        $plain = [];

        foreach (User::query()->whereNotNull('totp_secret')->get() as $user) {
            try {
                $secret = $user->totp_secret;
            } catch (DecryptException $e) {
                throw new RuntimeException('Não foi possível decifrar o TOTP do usuário '.$user->id.'.', 0, $e);
            }

            if (! is_string($secret) || $secret === '') {
                continue;
            }

            $plain[(int) $user->id] = $secret;
        }

        return $plain;
    }

    private function useEncrypter(Encrypter $encrypter): void
    {
        Model::encryptUsing($encrypter);
        app()->instance('encrypter', $encrypter);
        Crypt::clearResolvedInstance('encrypter');
    }

    private function rawKey(string $encodedKey): string
    {
        if (! str_starts_with($encodedKey, 'base64:')) {
            throw new RuntimeException('A APP_KEY nova tem de começar por base64:.');
        }

        $raw = base64_decode(substr($encodedKey, 7), true);
        if (! is_string($raw) || strlen($raw) !== 32) {
            throw new RuntimeException('A APP_KEY nova não tem 32 bytes.');
        }

        return $raw;
    }
}
