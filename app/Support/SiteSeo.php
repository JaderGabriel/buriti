<?php

namespace App\Support;

use App\Services\SettingService;

final class SiteSeo
{
    public function __construct(private SettingService $settings) {}

    /**
     * @return array{
     *     title: string,
     *     description: string,
     *     canonical: string,
     *     robots: string,
     *     og_type: string,
     *     og_image: string,
     *     og_image_alt: string,
     *     locale: string,
     *     site_name: string,
     *     json_ld: string
     * }
     */
    public function document(): array
    {
        $page = $this->page();

        return [
            'title' => $page['name'],
            'description' => $page['description'],
            'canonical' => $page['canonical'],
            'robots' => 'index,follow',
            'og_type' => 'website',
            'og_image' => $this->imageUrl(),
            'og_image_alt' => RuntimeVersions::name().' — '.RuntimeVersions::tagline(),
            'locale' => (string) config('buriti.seo.locale', 'pt_BR'),
            'site_name' => RuntimeVersions::name(),
            'json_ld' => $this->encodeJsonLd($this->jsonLd($page)),
        ];
    }

    public function sitemapXml(): string
    {
        $urls = [
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('privacy'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('cookies'), 'changefreq' => 'yearly', 'priority' => '0.3'],
        ];

        $body = '';
        foreach ($urls as $url) {
            $body .= "    <url>\n";
            $body .= '        <loc>'.$this->xml($url['loc'])."</loc>\n";
            $body .= '        <changefreq>'.$url['changefreq']."</changefreq>\n";
            $body .= '        <priority>'.$url['priority']."</priority>\n";
            $body .= "    </url>\n";
        }

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
{$body}</urlset>

XML;
    }

    public function robotsTxt(): string
    {
        $sitemap = route('seo.sitemap');

        return <<<TXT
User-agent: *
Allow: /
Disallow: /admin
Disallow: /jirau
Disallow: /depoimento/
Disallow: /ligar

Sitemap: {$sitemap}

TXT;
    }

    public function llmsTxt(): string
    {
        $name = RuntimeVersions::name();
        $tagline = RuntimeVersions::tagline();
        $home = route('home');
        $privacy = route('privacy');
        $cookies = route('cookies');
        $description = (string) config('buriti.seo.description');
        $area = (string) config('buriti.seo.area_served', 'Brasil');

        $services = '';
        foreach (config('buriti.services', []) as $service) {
            $title = trim((string) ($service['title'] ?? ''));
            $text = trim((string) ($service['description'] ?? ''));
            if ($title === '') {
                continue;
            }
            $services .= '- '.$title.($text !== '' ? ': '.$text : '')."\n";
        }

        $method = '';
        foreach (config('buriti.method', []) as $step) {
            $title = trim((string) ($step['title'] ?? ''));
            $text = trim((string) ($step['description'] ?? ''));
            if ($title === '') {
                continue;
            }
            $method .= '- '.$title.($text !== '' ? ': '.$text : '')."\n";
        }

        $contacts = $this->contactLines();
        $founder = $this->founder();
        $founderName = $founder['name'] ?? 'Jader Gabriel';
        $sameAs = $this->sameAs();
        $profiles = $sameAs === [] ? '' : "\n## Perfis\n\n".implode("\n", array_map(
            fn (string $url): string => '- '.$url,
            $sameAs
        ))."\n";

        return <<<TXT
# {$name}

> {$tagline}. {$description}

{$name} é a consultoria de tecnologia liderada por {$founderName}. Atende {$area} com sistemas, Moodle, indicadores e gestão de projetos — da proposta à operação.

Site oficial: {$home}

## Serviços

{$services}
## Método

{$method}
## Páginas

- [Início]({$home}): serviços, método, portfólio, depoimentos e contacto
- [Privacidade]({$privacy}): tratamento de dados e LGPD
- [Cookies]({$cookies}): cookies necessários e preferências de interface
{$profiles}
## Contacto

{$contacts}
TXT;
    }

    /**
     * @return array{description: string, canonical: string, name: string}
     */
    private function page(): array
    {
        $route = request()->route()?->getName();
        $pages = config('buriti.seo.pages', []);

        return match ($route) {
            'privacy' => [
                'description' => (string) ($pages['privacy'] ?? config('buriti.seo.description')),
                'canonical' => route('privacy'),
                'name' => 'Privacidade — '.RuntimeVersions::name(),
            ],
            'cookies' => [
                'description' => (string) ($pages['cookies'] ?? config('buriti.seo.description')),
                'canonical' => route('cookies'),
                'name' => 'Cookies — '.RuntimeVersions::name(),
            ],
            default => [
                'description' => (string) config('buriti.seo.description'),
                'canonical' => route('home'),
                'name' => RuntimeVersions::name().' — '.RuntimeVersions::tagline(),
            ],
        };
    }

    /**
     * @param  array{description: string, canonical: string, name: string}  $page
     * @return array<string, mixed>
     */
    private function jsonLd(array $page): array
    {
        $home = route('home');
        $orgId = $home.'#organization';
        $personId = $home.'#person';
        $websiteId = $home.'#website';
        $founder = $this->founder();
        $sameAs = $this->sameAs();
        $email = $this->setting('contact_email');

        $organization = [
            '@type' => ['Organization', 'ProfessionalService'],
            '@id' => $orgId,
            'name' => RuntimeVersions::name(),
            'alternateName' => array_values(array_filter(
                config('buriti.seo.alternate_names', []),
                fn ($name): bool => is_string($name) && $name !== ''
            )),
            'url' => $home,
            'logo' => $this->imageUrl(),
            'image' => $this->imageUrl(),
            'description' => (string) config('buriti.seo.description'),
            'slogan' => RuntimeVersions::tagline(),
            'areaServed' => (string) config('buriti.seo.area_served', 'Brasil'),
            'founder' => ['@id' => $personId],
            'knowsAbout' => $this->knowsAbout(),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Serviços '.RuntimeVersions::name(),
                'itemListElement' => $this->serviceOffers(),
            ],
        ];

        if ($sameAs !== []) {
            $organization['sameAs'] = $sameAs;
        }

        if ($email !== null) {
            $organization['email'] = $email;
        }

        $person = [
            '@type' => 'Person',
            '@id' => $personId,
            'name' => $founder['name'] ?? 'Jader Gabriel',
            'jobTitle' => $founder['role'] ?? 'Fundador',
            'url' => $home.'#equipe',
            'worksFor' => ['@id' => $orgId],
            'image' => asset('images/team/jader-gabriel.jpg'),
        ];

        $personSameAs = array_values(array_filter([
            $founder['links']['linkedin'] ?? null,
            $founder['links']['github'] ?? null,
            $founder['links']['telegram'] ?? null,
        ], fn ($url): bool => is_string($url) && $url !== ''));

        if ($personSameAs !== []) {
            $person['sameAs'] = $personSameAs;
        }

        $graph = [
            $organization,
            $person,
            [
                '@type' => 'WebSite',
                '@id' => $websiteId,
                'url' => $home,
                'name' => RuntimeVersions::name(),
                'description' => (string) config('buriti.seo.description'),
                'inLanguage' => 'pt-BR',
                'publisher' => ['@id' => $orgId],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $page['canonical'].'#webpage',
                'url' => $page['canonical'],
                'name' => $page['name'],
                'description' => $page['description'],
                'inLanguage' => 'pt-BR',
                'isPartOf' => ['@id' => $websiteId],
                'about' => ['@id' => $orgId],
            ],
        ];

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function serviceOffers(): array
    {
        $offers = [];

        foreach (config('buriti.services', []) as $service) {
            $title = trim((string) ($service['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $offers[] = [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $title,
                    'description' => trim((string) ($service['description'] ?? '')),
                    'provider' => ['@id' => route('home').'#organization'],
                    'areaServed' => (string) config('buriti.seo.area_served', 'Brasil'),
                    'url' => route('home').'#servicos',
                ],
            ];
        }

        return $offers;
    }

    /**
     * @return list<string>
     */
    private function knowsAbout(): array
    {
        return [
            'Consultoria em TI',
            'Laravel',
            'Moodle',
            'i-Educar',
            'Power BI',
            'Educação corporativa',
            'Gestão de projetos',
        ];
    }

    /**
     * @return list<string>
     */
    private function sameAs(): array
    {
        $founder = $this->founder();

        return array_values(array_unique(array_filter([
            $this->setting('linkedin_url'),
            $this->setting('github_url'),
            $this->setting('telegram_url'),
            $founder['links']['linkedin'] ?? null,
            $founder['links']['github'] ?? null,
            'https://jadergabriel.github.io/',
        ], fn ($url): bool => is_string($url) && $url !== '')));
    }

    /**
     * @return array<string, mixed>
     */
    private function founder(): array
    {
        foreach (config('buriti.team.people', []) as $person) {
            if (! empty($person['featured'])) {
                return $person;
            }
        }

        return config('buriti.team.people.0', []);
    }

    private function contactLines(): string
    {
        $lines = [];
        $email = $this->setting('contact_email');
        if ($email !== null) {
            $lines[] = '- E-mail: '.$email;
        }

        foreach ($this->sameAs() as $url) {
            $lines[] = '- '.$url;
        }

        $lines[] = '- Formulário: '.route('home').'#contato';

        return implode("\n", $lines)."\n";
    }

    private function setting(string $key): ?string
    {
        $value = trim((string) ($this->settings->get($key) ?? ''));

        return $value !== '' ? $value : null;
    }

    private function imageUrl(): string
    {
        return asset('images/logo-buriti.png');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function encodeJsonLd(array $payload): string
    {
        return (string) json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR
        );
    }

    private function xml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
