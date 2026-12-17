<?php

namespace App\Console\Commands;

use App\Services\ExposedSecretRotation;
use App\Services\Telegram\TelegramApiClient;
use Illuminate\Console\Command;
use Throwable;

class RotateExposedSecretsCommand extends Command
{
    protected $signature = 'security:rotate-exposed
        {--rekey : Gera uma APP_KEY nova e recifra segredos e TOTP}
        {--env-file= : Ficheiro .env a atualizar}
        {--password-file= : Ficheiro modo 600 onde gravar a nova senha de admin}
        {--skip-webhook : Não regista o webhook novo na API do Telegram}
        {--skip-google : Não revoga o refresh token do Google}';

    protected $description = 'Invalida sessões e roda segredos que o .env exposto comprometia, sem imprimir os valores.';

    public function handle(ExposedSecretRotation $rotation, TelegramApiClient $telegram): int
    {
        $envFile = (string) ($this->option('env-file') ?: $this->laravel->environmentFilePath());
        if (! is_file($envFile)) {
            $this->error('Ficheiro de ambiente não encontrado.');

            return self::FAILURE;
        }

        $env = $rotation->readEnvFile($envFile);
        $cleared = [];

        $auth = $rotation->invalidateAuthentication();
        $this->info("Sessões removidas: {$auth['sessions']}. Tokens de lembrar: {$auth['remember_tokens']}. Resets: {$auth['resets']}.");

        $adminPlain = (string) ($env['ADMIN_PASSWORD'] ?? '');
        $admin = $rotation->matchingAdmin($adminPlain);
        if ($admin !== null) {
            $password = ExposedSecretRotation::generatePassword();
            $rotation->replacePassword($admin, $password);
            $passwordFile = $this->writePasswordFile($password);
            $this->info('Senha do admin que coincidia com o .env foi substituída.');
            $this->line('Nova senha gravada em: '.$passwordFile);
            $cleared[] = 'ADMIN_PASSWORD';
        } elseif ($adminPlain !== '') {
            $this->warn('ADMIN_PASSWORD do .env não é a senha atual de nenhum admin. O valor foi apagado deste ficheiro para um seed não a repor.');
            $cleared[] = 'ADMIN_PASSWORD';
        } else {
            $this->line('ADMIN_PASSWORD já estava vazio.');
        }

        if (! $this->option('skip-webhook')) {
            $webhook = $this->rotateWebhook($rotation, $telegram, (string) ($env['APP_URL'] ?? config('app.url')));
            if ($webhook) {
                $cleared[] = 'TELEGRAM_WEBHOOK_SECRET';
            }
        }

        if (! $this->option('skip-google')) {
            $google = $rotation->revokeGoogleRefreshToken();
            $this->line(match ($google) {
                'revoked' => 'Refresh token do Google revogado. É preciso reconectar a conta no painel.',
                'absent' => 'Não havia refresh token do Google na base.',
                default => 'Não foi possível revogar o refresh token do Google. Troque-o na conta Google.',
            });
        }

        if ($this->option('rekey')) {
            $key = ExposedSecretRotation::generateAppKey();
            try {
                $rotation->reencryptUnderNewKey($key);
            } catch (Throwable $e) {
                $this->error('Recifragem abortada: '.$e->getMessage());

                return self::FAILURE;
            }

            $rotation->updateEnvFile($envFile, [
                'APP_KEY' => $key,
                'APP_PREVIOUS_KEYS' => '',
            ]);
            $this->info('APP_KEY substituída e dados recifrados. O PHP que serve o site tem de usar este mesmo ficheiro.');
        } else {
            $this->warn('APP_KEY mantida. Recifrar agora, com outro .env no servidor, impede o site de ler segredos e TOTP.');
        }

        $assignments = ['APP_DEBUG' => 'false'];
        foreach ($cleared as $key) {
            $assignments[$key] = '';
        }
        $rotation->updateEnvFile($envFile, $assignments);
        @chmod($envFile, 0600);

        $this->line('Segredos de terceiros que este comando não consegue emitir de novo: token do bot Telegram, senha da caixa de correio, senha MySQL e client secret do Google.');

        return self::SUCCESS;
    }

    private function rotateWebhook(ExposedSecretRotation $rotation, TelegramApiClient $telegram, string $appUrl): bool
    {
        $previous = (string) config('services.telegram.webhook_secret');
        $secret = $rotation->rotateWebhookSecret();
        $url = rtrim($appUrl, '/').'/webhooks/telegram/'.$secret;

        if (! $telegram->configured()) {
            $rotation->restoreWebhookSecret($previous !== '' ? $previous : null);
            $this->warn('Token do bot ausente. Webhook não foi trocado.');

            return false;
        }

        try {
            $result = $telegram->setWebhook($url, $secret, true);
        } catch (Throwable) {
            $result = ['ok' => false];
        }

        if (! ($result['ok'] ?? false)) {
            $rotation->restoreWebhookSecret($previous !== '' ? $previous : null);
            try {
                if ($previous !== '') {
                    $telegram->setWebhook(rtrim($appUrl, '/').'/webhooks/telegram/'.$previous, $previous, false);
                }
            } catch (Throwable) {
                // O segredo na base já voltou ao anterior.
            }
            $this->warn('A API do Telegram não aceitou o webhook novo. O segredo anterior foi mantido.');

            return false;
        }

        $this->info('Segredo do webhook substituído e registado no Telegram.');

        return true;
    }

    private function writePasswordFile(string $password): string
    {
        $path = (string) ($this->option('password-file') ?: '');
        if ($path === '') {
            $dir = (string) (getenv('HOME') ?: sys_get_temp_dir());
            $path = $dir.'/.buriti-admin-password';
        }

        $directory = dirname($path);
        if (! is_dir($directory)) {
            mkdir($directory, 0700, true);
        }

        file_put_contents($path, $password."\n");
        chmod($path, 0600);

        return $path;
    }
}
