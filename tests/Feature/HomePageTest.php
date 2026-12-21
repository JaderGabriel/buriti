<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Services\SettingService;
use App\Support\RuntimeVersions;
use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('BURI-TI', false);
        $response->assertSee('Tecnologia para Pessoas', false);
        $response->assertSee('varsenne-site-verification', false);
        $response->assertSee('varsenne-e8e4345d20e106f48f60f2c78f94720c', false);
        $response->assertSee('Consultoria em TI', false);
        $response->assertSee('Do primeiro contato à operação', false);
        $response->assertSee('Área admin', false);
        $response->assertSee('Equipe', false);
        $response->assertSee('Jader Gabriel', false);
        $response->assertSee('images/team/jader-gabriel.jpg', false);
        $response->assertSee('Fundador', false);
        $response->assertSee('/admin"', false);
        $response->assertSee('Pronto para o próximo passo digital?', false);
        $response->assertSee('Proposta objetiva, escopo claro', false);
        $response->assertSee('mobile-proposal-fab', false);
        $response->assertSee('data-mobile-proposal-fab', false);
        $response->assertSee('Fluxo', false);
        $response->assertSee('Como trabalhamos', false);
        $response->assertSee('aria-label="Área admin"', false);
        $response->assertSee('method-flow', false);
        $response->assertSee('O que o contratante precisa ver', false);
        $response->assertSee('Como o resultado é produzido', false);
        $response->assertSee('Processo de desenvolvimento', false);
        $response->assertSee('Moodle', false);
        $response->assertSee('WordPress', false);
        $response->assertSee('Tecnologias, sistemas e operação', false);
        $response->assertSee('cPanel', false);
        $response->assertSee('Experiência direta', false);
        $response->assertSee('cdn.jsdelivr.net/npm/simple-icons@14/icons/laravel.svg', false);
        $response->assertSee('images/tech/ieducar-icon.png', false);
        $response->assertSee('images/tech/power-bi.svg', false);
        $response->assertSee('Operacional', false);
    }

    public function test_career_modal_is_closed_by_default(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('Ver trajetória completa', $html);
        $this->assertStringContainsString('data-dialog-open="career-modal-0"', $html);
        $this->assertStringContainsString('class="career-dialog"', $html);
        $this->assertStringContainsString('id="career-modal-0"', $html);
        $this->assertStringContainsString('role="dialog"', $html);
        $this->assertStringContainsString('aria-label="Fechar trajetória"', $html);
        $this->assertStringContainsString('data-dialog-close', $html);
        $this->assertStringContainsString(' hidden', $html);
        // Botão "Fechar" de texto no rodapé do modal removido; só permanece o X no topo.
        $this->assertDoesNotMatchRegularExpression(
            '/border-t border-line pt-5[\s\S]*?>\s*Fechar\s*</',
            $html
        );
    }

    public function test_home_page_turns_project_types_as_books(): void
    {
        Project::factory()->public()->create([
            'name' => 'Livro Integração Um',
            'category' => 'Integração',
            'featured_on_home' => false,
            'repo_is_private' => false,
            'sort_order' => 1,
        ]);
        Project::factory()->public()->create([
            'name' => 'Livro Integração Dois',
            'category' => 'Integração',
            'featured_on_home' => false,
            'repo_is_private' => false,
            'sort_order' => 2,
        ]);
        Project::factory()->public()->create([
            'name' => 'Livro Integração Três',
            'category' => 'Integração',
            'featured_on_home' => false,
            'repo_is_private' => false,
            'sort_order' => 3,
        ]);
        Project::factory()->public()->create([
            'name' => 'Livro Integração Quatro',
            'category' => 'Integração',
            'featured_on_home' => false,
            'repo_is_private' => false,
            'sort_order' => 4,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-project-book', false)
            ->assertSee('project-book__spread', false)
            ->assertSee('Páginas de Código aberto', false)
            ->assertSee('Página anterior', false)
            ->assertSee('Próxima página', false)
            ->assertDontSee('data-book-goto', false)
            ->assertSee('Livro Integração Um', false)
            ->assertSee('Livro Integração Dois', false)
            ->assertSee('Livro Integração Três', false)
            ->assertSee('Livro Integração Quatro', false)
            ->assertSee('Cada tipo vira como um caderno', false);
    }

    public function test_home_footer_shows_system_versions_below_copyright(): void
    {
        $versions = RuntimeVersions::labels();

        $html = $this->get(route('home'))->assertOk()->getContent();
        $versionsPos = strpos($html, 'site-versions');
        $copyrightPos = strpos($html, '©');

        $this->assertNotFalse($versionsPos);
        $this->assertNotFalse($copyrightPos);
        $this->assertGreaterThan($copyrightPos, $versionsPos);
        $this->assertStringContainsString($versions['php'], $html);
        $this->assertStringContainsString($versions['laravel'], $html);
        $this->assertStringContainsString(RuntimeVersions::short(), $html);
        $this->assertStringContainsString('data-back-to-top', $html);
    }

    public function test_home_footer_shows_varsenne_seal_for_light_and_dark_themes(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('https://varsenne.com.br/verify/buriti-be8fbd', $html);
        $this->assertStringContainsString('https://api.varsenne.com.br/api/badges/4aa3b21f-f16c-4753-aa97-4fdd5ba88745?theme=light', $html);
        $this->assertStringContainsString('https://api.varsenne.com.br/api/badges/4aa3b21f-f16c-4753-aa97-4fdd5ba88745"', $html);
        $this->assertStringContainsString('site-varsenne-seal__img--light', $html);
        $this->assertStringContainsString('site-varsenne-seal__img--dark', $html);
        $this->assertStringContainsString('alt="Selo Varsenne"', $html);
        $this->assertStringContainsString('rel="noopener"', $html);

        $sealPos = strpos($html, 'site-varsenne-seal');
        $copyrightPos = strpos($html, '©');
        $versionsPos = strpos($html, 'site-versions');

        $this->assertNotFalse($sealPos);
        $this->assertNotFalse($copyrightPos);
        $this->assertNotFalse($versionsPos);
        $this->assertGreaterThan($copyrightPos, $sealPos);
        $this->assertGreaterThan($sealPos, $versionsPos);
    }

    public function test_home_page_shows_public_projects_only(): void
    {
        $public = Project::factory()->public()->create(['name' => 'Projeto Público BURITI']);
        Project::factory()->create(['name' => 'Projeto Privado BURITI', 'is_public' => false]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee($public->name, false);
        $response->assertDontSee('Projeto Privado BURITI', false);
    }

    public function test_home_page_shows_private_repo_cases_without_links(): void
    {
        $private = Project::factory()->privateRepo()->create([
            'name' => 'Case NDA Municipal',
            'github_url' => 'https://github.com/JaderGabriel/secret-repo',
            'website_url' => 'https://internal.example/secret',
            'information' => 'Entrega confidencial de BI municipal.',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Case NDA Municipal', false);
        $response->assertSee('Projetos restritos', false);
        $response->assertSee('Código confidencial', false);
        $response->assertDontSee('https://github.com/JaderGabriel/secret-repo', false);
        $response->assertDontSee('https://internal.example/secret', false);
        $this->assertTrue($private->fresh()->repo_is_private);
    }

    public function test_home_page_shows_configured_contact_channels(): void
    {
        app(SettingService::class)->putMany([
            'contact_email' => 'contato@buriti.dev.br',
            'contact_phone' => '+55 11 99999-0000',
            'contact_whatsapp' => 'buriti_demo',
            'telegram_url' => 'https://t.me/buriti_demo',
            'telegram_handle' => '@buriti_demo',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('mailto:contato@buriti.dev.br', false);
        $response->assertSee('Enviar e-mail', false);
        $response->assertDontSee('aria-label="Ligar"', false);
        $response->assertSee('Abrir WhatsApp', false);
        $response->assertSee('https://wa.me/buriti_demo', false);
        $response->assertSee('@buriti_demo', false);
        $response->assertDontSee('99999-0000', false);
        $response->assertDontSee('WhatsApp direto', false);
    }

    public function test_home_page_shows_expertise_and_portfolio_signals(): void
    {
        Project::factory()->public()->create([
            'name' => 'Servlitcys Destaque',
            'category' => 'BI & Painéis',
            'stack' => ['Laravel', 'Power BI'],
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Gestão e tecnologia na prática', false);
        $response->assertSee('Educação corporativa e Moodle na prática', false);
        $response->assertSee('Trajetória consolidada', false);
        $response->assertSee('Moodle e educação corporativa', false);
        $response->assertSee('Power BI', false);
        $response->assertSee('Servlitcys Destaque', false);
        $response->assertSee('BI &amp; Painéis', false);
        $response->assertSee('LMS, CMS e conteúdo', false);
    }

    public function test_home_page_lists_odin_as_private_portfolio_without_github_link(): void
    {
        Project::factory()->privateRepo()->create([
            'name' => 'Odin',
            'category' => 'LMS / Moodle',
            'information' => 'Sistema de gestão para ambiente Moodle.',
            'github_url' => 'https://github.com/JaderGabriel/Odin',
            'stack' => ['PHP', 'Moodle'],
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Odin', false);
        $response->assertSee('Moodle', false);
        $response->assertDontSee('https://github.com/JaderGabriel/Odin', false);
    }

    public function test_home_page_features_public_advanced_reports_package(): void
    {
        $this->seed(PortfolioSeeder::class);

        $project = Project::query()->where('name', 'i-Educar Relatórios Avançados')->first();

        $this->assertNotNull($project);
        $this->assertTrue($project->is_public);
        $this->assertTrue($project->featured_on_home);
        $this->assertFalse($project->repo_is_private);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Projetos em destaque', false)
            ->assertSee('i-Educar Relatórios Avançados', false)
            ->assertSee('https://github.com/JaderGabriel/i-educar-advreport-package', false)
            ->assertSee('Dompdf', false);
    }

    public function test_servlitcys_uses_bundled_favicon_as_logo(): void
    {
        $this->seed(PortfolioSeeder::class);

        $project = Project::query()->where('name', 'Servlitcys')->first();

        $this->assertNotNull($project);
        $this->assertSame('images/projects/servlitcys.svg', $project->logo_path);
        $this->assertStringContainsString('images/projects/servlitcys.svg', (string) $project->logoUrl());

        $this->assertNull($project->github_url);
        $this->assertSame('https://analise.serventecassessoria.com.br', $project->website_url);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('images/projects/servlitcys.svg', false)
            ->assertSee('Servlitcys', false)
            ->assertSee('https://analise.serventecassessoria.com.br', false)
            ->assertDontSee('https://github.com/JaderGabriel/serventec-servlitcys', false);
    }

    public function test_call_page_opens_tel_link(): void
    {
        app(SettingService::class)->putMany([
            'contact_phone' => '+55 11 99999-0000',
        ]);

        $this->get(route('contact.call'))
            ->assertOk()
            ->assertSee('tel:+5511999990000', false)
            ->assertSee('Ligar agora', false)
            ->assertSee('noindex', false);
    }

    public function test_call_page_is_hidden_without_phone(): void
    {
        $this->get(route('contact.call'))->assertNotFound();
    }
}
