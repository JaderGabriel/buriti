<?php

namespace Tests\Feature\Console;

use App\Models\Setting;
use App\Models\User;
use App\Services\ExposedSecretRotation;
use App\Services\SettingService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RotateExposedSecretsTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_replaces_leaked_admin_password_webhook_and_google_token(): void
    {
        config([
            'services.telegram.bot_token' => '123456:TESTTOKEN',
            'services.telegram.webhook_secret' => 'old-webhook-secret',
            'app.url' => 'https://buriti.test',
        ]);

        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true, 'result' => true]),
            'oauth2.googleapis.com/*' => Http::response('', 200),
        ]);

        $admin = User::factory()->create();
        $admin->forceFill([
            'is_admin' => true,
            'is_active' => true,
            'password' => Hash::make('leaked-admin'),
            'remember_token' => 'remember-me',
        ])->save();

        app(SettingService::class)->putSecret('telegram_webhook_secret', 'old-webhook-secret');
        app(SettingService::class)->putSecret('google_refresh_token', 'refresh-leaked');

        DB::table('sessions')->insert([
            'id' => 'sess-leaked',
            'user_id' => $admin->id,
            'payload' => 'payload',
            'last_activity' => time(),
        ]);

        $envFile = tempnam(sys_get_temp_dir(), 'buriti-env');
        $passwordFile = tempnam(sys_get_temp_dir(), 'buriti-pass');
        file_put_contents($envFile, implode("\n", [
            'APP_DEBUG=true',
            'APP_URL=https://buriti.test',
            'APP_KEY=base64:existing',
            'ADMIN_PASSWORD="leaked-admin"',
            'TELEGRAM_WEBHOOK_SECRET=old-webhook-secret',
            '',
        ]));

        $this->artisan('security:rotate-exposed', [
            '--env-file' => $envFile,
            '--password-file' => $passwordFile,
        ])->doesntExpectOutputToContain('leaked-admin')
            ->doesntExpectOutputToContain('old-webhook-secret')
            ->doesntExpectOutputToContain('refresh-leaked')
            ->expectsOutputToContain('Senha do admin que coincidia com o .env foi substituída.')
            ->expectsOutputToContain('Segredo do webhook substituído e registado no Telegram.')
            ->expectsOutputToContain('Refresh token do Google revogado.')
            ->assertSuccessful();

        $newPassword = trim((string) file_get_contents($passwordFile));
        $admin->refresh();

        $this->assertNotSame('leaked-admin', $newPassword);
        $this->assertFalse(Hash::check('leaked-admin', $admin->password));
        $this->assertTrue(Hash::check($newPassword, $admin->password));
        $this->assertNull($admin->remember_token);
        $this->assertSame(0, DB::table('sessions')->count());

        $webhook = app(SettingService::class)->getSecret('telegram_webhook_secret');
        $this->assertNotSame('old-webhook-secret', $webhook);
        $this->assertNull(app(SettingService::class)->getSecret('google_refresh_token'));

        $env = (string) file_get_contents($envFile);
        $this->assertStringContainsString('APP_DEBUG=false', $env);
        $this->assertStringContainsString('ADMIN_PASSWORD=', $env);
        $this->assertStringContainsString('TELEGRAM_WEBHOOK_SECRET=', $env);
        $this->assertStringNotContainsString('leaked-admin', $env);
        $this->assertStringNotContainsString('old-webhook-secret', $env);
        $this->assertStringContainsString('APP_KEY=base64:existing', $env);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'oauth2.googleapis.com/revoke')
                && ($request->data()['token'] ?? null) === 'refresh-leaked';
        });

        @unlink($envFile);
        @unlink($passwordFile);
    }

    public function test_rekey_invalidates_the_previous_app_key(): void
    {
        $settings = app(SettingService::class);
        $settings->putSecret('mail_password', 'caixa-secreta');

        $user = User::factory()->create();
        $user->forceFill([
            'totp_secret' => 'JBSWY3DPEHPK3PXP',
            'totp_confirmed_at' => now(),
        ])->save();

        $old = app('encrypter');
        $originalKey = config('app.key');
        $previousCiphertext = (string) Setting::query()->where('key', 'mail_password')->value('value');

        $key = ExposedSecretRotation::generateAppKey();
        try {
            app(ExposedSecretRotation::class)->reencryptUnderNewKey($key);

            $this->assertSame('caixa-secreta', $settings->getSecret('mail_password'));
            $this->assertSame('JBSWY3DPEHPK3PXP', $user->fresh()->totp_secret);

            $ciphertext = (string) Setting::query()->where('key', 'mail_password')->value('value');
            $this->assertNotSame($previousCiphertext, $ciphertext);

            $this->expectException(DecryptException::class);
            $old->decryptString($ciphertext);
        } finally {
            config(['app.key' => $originalKey, 'app.previous_keys' => []]);
            User::encryptUsing(null);
            app()->instance('encrypter', $old);
            \Illuminate\Support\Facades\Crypt::clearResolvedInstance('encrypter');
        }
    }
}
