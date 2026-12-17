<?php

namespace Tests\Feature\Admin;

use App\Models\LoginActivity;
use App\Models\User;
use App\Services\Auth\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'email' => 'admin@buriti.dev.br',
            'is_admin' => true,
        ]);
    }

    public function test_users_form_shows_random_password_generator(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.users.create'))
            ->assertOk()
            ->assertSee('Gerar senha aleatória', false)
            ->assertSee('data-password-generator', false)
            ->assertSee('data-password-toggle', false)
            ->assertSee('Copiar', false);

        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Criar usuário', false)
            ->assertSee('Editar', false);

        $other = User::factory()->create(['name' => 'Outro User']);
        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Desativar', false)
            ->assertSee('Outro User', false);
    }

    public function test_admin_can_deactivate_and_reactivate_user(): void
    {
        $user = User::factory()->create([
            'email' => 'outro@buriti.dev.br',
            'is_admin' => true,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.users.toggle-active', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertFalse($user->fresh()->is_active);

        auth()->logout();

        $this->post('/admin/login', [
            'login' => 'outro@buriti.dev.br',
            'password' => 'password',
        ])->assertSessionHasErrors('login');

        $this->actingAs($this->admin)
            ->patch(route('admin.users.toggle-active', $user))
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue($user->fresh()->is_active);
    }

    public function test_sidebar_has_users_not_profile_nav(): void
    {
        $html = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('Sistema', $html);
        $this->assertStringContainsString('Comercial', $html);
        $this->assertStringContainsString('Entrega', $html);
        $this->assertStringContainsString('Jirau', $html);
        $this->assertStringNotContainsString('Segurança / Perfil', $html);
        $this->assertStringNotContainsString('Meu perfil', $html);
        $this->assertStringNotContainsString('CRM / Contatos', $html);
    }

    public function test_admin_can_create_user_with_avatar(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Novo Admin',
            'username' => 'novoadmin',
            'email' => 'novo@buriti.dev.br',
            'password' => 'Senha1234',
            'password_confirmation' => 'Senha1234',
            'is_admin' => '1',
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ])->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'novo@buriti.dev.br')->first();
        $this->assertNotNull($user);
        $this->assertSame('novoadmin', $user->username);
        $this->assertTrue($user->is_admin);
        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
    }

    public function test_admin_can_update_profile_and_password(): void
    {
        $this->actingAs($this->admin)->put(route('admin.profile.update'), [
            'name' => 'Jader Atualizado',
            'username' => $this->admin->username,
            'email' => $this->admin->email,
            'current_password' => 'password',
            'password' => 'NovaSenha99',
            'password_confirmation' => 'NovaSenha99',
        ])->assertRedirect(route('admin.profile.edit'));

        $this->admin->refresh();
        $this->assertSame('Jader Atualizado', $this->admin->name);
        $this->assertTrue(Hash::check('NovaSenha99', $this->admin->password));
    }

    public function test_admin_can_update_avatar_separately(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)->put(route('admin.profile.avatar'), [
            'avatar' => UploadedFile::fake()->image('me.png'),
        ])->assertRedirect(route('admin.profile.edit'));

        $this->admin->refresh();
        $this->assertNotNull($this->admin->avatar_path);
        Storage::disk('public')->assertExists($this->admin->avatar_path);

        $this->actingAs($this->admin)->put(route('admin.users.avatar', $this->admin), [
            'avatar' => UploadedFile::fake()->image('user.jpg'),
        ])->assertRedirect(route('admin.users.edit', $this->admin));

        $this->admin->refresh();
        $this->assertNotNull($this->admin->avatar_path);
        Storage::disk('public')->assertExists($this->admin->avatar_path);

        $edit = $this->actingAs($this->admin)
            ->get(route('admin.users.edit', $this->admin))
            ->assertOk();

        $edit->assertSee('Salvar foto', false);
        $edit->assertSee('Salvar dados da conta', false);
        $edit->assertSee('Só atualiza a imagem do perfil.', false);
        $edit->assertSee('/storage/'.$this->admin->avatar_path, false);
        $edit->assertSee('data-avatar-preview', false);
        $edit->assertDontSee('x-if="preview"', false);

        $profile = $this->actingAs($this->admin)
            ->get(route('admin.profile.edit'))
            ->assertOk();

        $profile->assertSee('/storage/'.$this->admin->avatar_path, false);
        $profile->assertSee('data-avatar-preview-image', false);
    }

    public function test_avatar_update_requires_file_or_removal(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.profile.edit'))
            ->put(route('admin.profile.avatar'), [])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHasErrors('avatar');
    }

    public function test_svg_avatar_is_rejected(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin)
            ->from(route('admin.profile.edit'))
            ->put(route('admin.profile.avatar'), [
                'avatar' => UploadedFile::fake()->create('xss.svg', 40, 'image/svg+xml'),
            ])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHasErrors('avatar');

        $this->assertNull($this->admin->fresh()->avatar_path);
    }

    public function test_non_admin_cannot_manage_users(): void
    {
        $user = User::factory()->withoutAdminAccess()->create();

        $this->actingAs($user)
            ->get(route('admin.users.index'))
            ->assertRedirect(route('jirau.home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_non_admin_cannot_login_to_panel(): void
    {
        $user = User::factory()->withoutAdminAccess()->create([
            'email' => 'ops@buriti.dev.br',
            'password' => 'password',
        ]);

        $this->from(route('login'))->post(route('login'), [
            'login' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
        $this->assertDatabaseHas('login_activities', [
            'email' => $user->email,
            'successful' => 0,
        ]);
    }

    public function test_successful_login_records_activity(): void
    {
        $this->fakeTelegramApi();
        $this->admin->forceFill(['telegram_chat_id' => '999001'])->save();

        $this->post(route('login'), [
            'login' => $this->admin->email,
            'password' => 'password',
        ])->assertRedirect(route('login.two-factor'));

        $this->post(route('login.two-factor.confirm'), [
            'code' => $this->lastTelegramTwoFactorCode(),
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);
        $this->assertNotNull($this->admin->fresh()->last_login_at);
        $this->assertDatabaseHas('login_activities', [
            'user_id' => $this->admin->id,
            'successful' => 1,
        ]);
    }

    public function test_profile_page_loads_for_authenticated_user(): void
    {
        LoginActivity::query()->create([
            'user_id' => $this->admin->id,
            'email' => $this->admin->email,
            'successful' => true,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'created_at' => now(),
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Meu perfil', false)
            ->assertSee('Sessões ativas', false)
            ->assertDontSee('sessãoões', false)
            ->assertSee('Histórico de login', false)
            ->assertSee('Verificação em dois fatores', false)
            ->assertSee('Vincular iPhone', false);
    }

    public function test_users_index_shows_system_login_logs(): void
    {
        $other = User::factory()->create(['name' => 'Maria Ops', 'email' => 'maria@buriti.dev.br']);

        LoginActivity::query()->create([
            'user_id' => $other->id,
            'email' => $other->email,
            'successful' => true,
            'ip_address' => '10.0.0.8',
            'user_agent' => 'Mozilla/5.0',
            'created_at' => now(),
        ]);

        LoginActivity::query()->create([
            'user_id' => null,
            'email' => 'falha@buriti.dev.br',
            'successful' => false,
            'ip_address' => '10.0.0.9',
            'user_agent' => 'curl',
            'created_at' => now()->subMinute(),
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Logs de acesso do sistema', false)
            ->assertSee('Maria Ops', false)
            ->assertSee('falha@buriti.dev.br', false)
            ->assertSee('10.0.0.8', false)
            ->assertSee('Sucesso', false)
            ->assertSee('Falha', false);
    }

    public function test_user_edit_shows_only_that_users_login_logs(): void
    {
        $target = User::factory()->create(['name' => 'Alvo Logs', 'email' => 'alvo@buriti.dev.br']);
        $other = User::factory()->create(['email' => 'outro-logs@buriti.dev.br']);

        LoginActivity::query()->create([
            'user_id' => $target->id,
            'email' => $target->email,
            'successful' => true,
            'ip_address' => '192.168.1.10',
            'user_agent' => 'TargetAgent',
            'created_at' => now(),
        ]);

        LoginActivity::query()->create([
            'user_id' => $other->id,
            'email' => $other->email,
            'successful' => true,
            'ip_address' => '192.168.1.99',
            'user_agent' => 'OtherAgent',
            'created_at' => now(),
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.users.edit', $target))
            ->assertOk()
            ->assertSee('Log deste usuário', false)
            ->assertSee('Sessões deste usuário', false)
            ->assertSee('192.168.1.10', false)
            ->assertDontSee('192.168.1.99', false);
    }

    public function test_admin_can_list_and_revoke_user_sessions(): void
    {
        config(['session.driver' => 'database']);

        $target = User::factory()->create(['name' => 'Sessão Alvo']);

        DB::table('sessions')->insert([
            [
                'id' => 'sess-target-1',
                'user_id' => $target->id,
                'ip_address' => '10.0.0.55',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0.0.0',
                'payload' => 'x',
                'last_activity' => now()->timestamp,
            ],
            [
                'id' => 'sess-target-2',
                'user_id' => $target->id,
                'ip_address' => '10.0.0.56',
                'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) Mobile Safari/604.1',
                'payload' => 'x',
                'last_activity' => now()->subHour()->timestamp,
            ],
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Sessões ativas', false)
            ->assertSee('2 sessões', false)
            ->assertDontSee('sessãoões', false)
            ->assertSee('Sessão Alvo', false)
            ->assertSee('10.0.0.55', false)
            ->assertSee('Chrome · Windows', false)
            ->assertSee('Mobile', false);

        $this->actingAs($this->admin)
            ->delete(route('admin.users.sessions.destroy', [$target, 'sess-target-2']))
            ->assertRedirect();

        $this->assertDatabaseMissing('sessions', ['id' => 'sess-target-2']);
        $this->assertDatabaseHas('sessions', ['id' => 'sess-target-1']);

        $this->actingAs($this->admin)
            ->delete(route('admin.users.sessions.destroy-all', $target))
            ->assertRedirect();

        $this->assertDatabaseMissing('sessions', ['id' => 'sess-target-1']);
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get(route('home'));

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
        $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        $response->assertHeader('Cross-Origin-Resource-Policy', 'same-origin');
        $response->assertHeaderMissing('Strict-Transport-Security');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("script-src 'self' 'unsafe-inline' 'unsafe-eval'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
    }

    public function test_hsts_is_sent_on_https(): void
    {
        url()->forceScheme('https');

        $response = $this->get('/');

        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    public function test_admin_can_link_ios_passwords_two_factor(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.profile.edit'))
            ->post(route('admin.profile.ios-2fa.start'), [
                'current_password' => 'password',
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $secret = session(TotpService::SETUP_SESSION_KEY);
        $this->assertNotEmpty($secret);

        $this->actingAs($this->admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('otpauth://totp/', false)
            ->assertSee('Adicionar no app Senhas', false);

        $this->actingAs($this->admin)
            ->from(route('admin.profile.edit'))
            ->post(route('admin.profile.ios-2fa.confirm'), [
                'current_password' => 'password',
                'code' => app(TotpService::class)->at($secret, time()),
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $this->assertTrue($this->admin->fresh()->hasIosTwoFactor());
        $this->assertFalse(session()->has(TotpService::SETUP_SESSION_KEY));
    }

    public function test_cannot_start_ios_two_factor_without_current_password(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.profile.edit'))
            ->post(route('admin.profile.ios-2fa.start'))
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHasErrors('current_password');

        $this->assertFalse(session()->has(TotpService::SETUP_SESSION_KEY));
    }

    public function test_cannot_remove_ios_two_factor_without_telegram(): void
    {
        $totp = app(TotpService::class);
        $this->admin->forceFill([
            'totp_secret' => $totp->generateSecret(),
            'totp_confirmed_at' => now(),
        ])->save();

        $this->actingAs($this->admin)
            ->from(route('admin.profile.edit'))
            ->delete(route('admin.profile.ios-2fa.destroy'), [
                'current_password' => 'password',
            ])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHasErrors('totp');

        $this->assertTrue($this->admin->fresh()->hasIosTwoFactor());
    }

    public function test_can_remove_ios_two_factor_when_telegram_is_linked(): void
    {
        $totp = app(TotpService::class);
        $this->admin->forceFill([
            'telegram_chat_id' => '999001',
            'totp_secret' => $totp->generateSecret(),
            'totp_confirmed_at' => now(),
        ])->save();

        $this->actingAs($this->admin)
            ->from(route('admin.profile.edit'))
            ->delete(route('admin.profile.ios-2fa.destroy'), [
                'current_password' => 'password',
            ])
            ->assertRedirect(route('admin.profile.edit'))
            ->assertSessionHas('success');

        $this->assertFalse($this->admin->fresh()->hasIosTwoFactor());
    }

    public function test_admin_can_update_and_delete_another_user(): void
    {
        $user = User::factory()->withoutAdminAccess()->create([
            'name' => 'Colaborador',
            'username' => 'colabuser',
            'email' => 'colab@buriti.dev.br',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Colaborador Atualizado',
                'username' => 'colabuser',
                'email' => 'colab@buriti.dev.br',
            ])
            ->assertRedirect(route('admin.users.edit', $user))
            ->assertSessionHas('success');

        $this->assertSame('Colaborador Atualizado', $user->fresh()->name);
        $this->assertFalse($user->fresh()->is_admin);

        $this->actingAs($this->admin)
            ->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $this->admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHasErrors('user');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        $this->actingAs($this->admin)
            ->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
