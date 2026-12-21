<?php

namespace Tests\Feature;

use App\Support\RuntimeVersions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_privacy_and_cookies_pages_are_public(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('Política de Privacidade', false)
            ->assertSee('LGPD', false)
            ->assertSee('Telegram', false)
            ->assertSee('Google', false)
            ->assertSee('Varsenne', false)
            ->assertSee('api.varsenne.com.br', false)
            ->assertSee('TOTP', false)
            ->assertSee('chave de acesso', false)
            ->assertSee('WebAuthn', false)
            ->assertSee('CRM', false)
            ->assertSee('©', false);

        $this->get(route('cookies'))
            ->assertOk()
            ->assertSee('Política de Cookies', false)
            ->assertSee('buriti-cookie-consent', false)
            ->assertSee('estritamente necessários', false)
            ->assertSee('buriti-passkey-preferred', false);
    }

    public function test_home_footer_navigation_only_lists_privacy_and_cookies(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertSame(1, preg_match('/Navegação(.*?)Conta e redes/s', $html, $matches));

        $nav = $matches[1];
        $this->assertStringContainsString('Privacidade', $nav);
        $this->assertStringContainsString('Cookies', $nav);
        $this->assertStringNotContainsString('Serviços', $nav);
        $this->assertStringNotContainsString('Portfólio', $nav);
        $this->assertStringNotContainsString('Contato', $nav);
    }

    public function test_home_footer_shows_copyright_and_legal_links(): void
    {
        $versions = RuntimeVersions::labels();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('site-versions', false)
            ->assertSee($versions['php'], false)
            ->assertSee($versions['laravel'], false)
            ->assertSee(RuntimeVersions::short(), false)
            ->assertSee('©', false)
            ->assertSee('Desenvolvido e mantido por', false)
            ->assertSee('Política de Privacidade', false)
            ->assertSee('Política de Cookies', false)
            ->assertSee('site-varsenne-seal', false)
            ->assertSee('Cookies e privacidade', false)
            ->assertSee('Aceitar', false)
            ->assertSee('cookie-banner', false);
    }
}
