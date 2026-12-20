<?php

namespace Tests\Feature;

use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_exposes_canonical_social_tags_and_json_ld(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="'.route('home').'">', $html);
        $this->assertStringContainsString('name="robots" content="index,follow"', $html);
        $this->assertStringContainsString('property="og:title"', $html);
        $this->assertStringContainsString('property="og:url" content="'.route('home').'"', $html);
        $this->assertStringContainsString('name="twitter:card" content="summary"', $html);
        $this->assertStringContainsString('application/ld+json', $html);
        $this->assertStringContainsString('ProfessionalService', $html);
        $this->assertStringContainsString('Jader Gabriel', $html);
        $this->assertStringContainsString('Moodle', $html);
        $this->assertStringContainsString(route('seo.sitemap'), $html);
        $this->assertStringNotContainsString('noindex', $html);
    }

    public function test_legal_pages_have_their_own_canonical_and_description(): void
    {
        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('privacy').'">', false)
            ->assertSee('Política de privacidade da BURI-TI', false)
            ->assertSee('index,follow', false);

        $this->get(route('cookies'))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('cookies').'">', false)
            ->assertSee('Política de cookies da BURI-TI', false);
    }

    public function test_sitemap_lists_public_pages_only(): void
    {
        $response = $this->get(route('seo.sitemap'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee(route('home'), false);
        $response->assertSee(route('privacy'), false);
        $response->assertSee(route('cookies'), false);
        $response->assertDontSee('/admin', false);
        $response->assertDontSee('/jirau', false);
    }

    public function test_robots_txt_points_to_sitemap_and_hides_private_areas(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('Sitemap: '.route('seo.sitemap'), false);
        $response->assertSee('Disallow: /admin', false);
        $response->assertSee('Disallow: /jirau', false);
        $response->assertSee('Disallow: /depoimento/', false);
        $response->assertSee('Allow: /', false);
    }

    public function test_llms_txt_describes_services_and_official_site(): void
    {
        app(SettingService::class)->putMany([
            'contact_email' => 'contato@buriti.dev.br',
        ]);

        $response = $this->get('/llms.txt');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('# BURI-TI', false);
        $response->assertSee('Site oficial: '.route('home'), false);
        $response->assertSee('Consultoria em TI', false);
        $response->assertSee('Moodle e educação corporativa', false);
        $response->assertSee('Jader Gabriel', false);
        $response->assertSee('contato@buriti.dev.br', false);
        $response->assertSee(route('privacy'), false);
    }

    public function test_login_page_is_not_indexed(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('noindex, nofollow', false)
            ->assertDontSee('application/ld+json', false);
    }
}
