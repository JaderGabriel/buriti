@extends('layouts.app')

@push('head')
    @include('site.partials.seo')
@endpush

@section('body')
@php
    $sectionHref = static fn (string $id): string => request()->routeIs('home')
        ? '#'.$id
        : route('home').'#'.$id;
@endphp
<div class="site-shell" data-site-shell>
    <header class="sticky top-0 z-50 border-b border-line" data-site-header>
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5 sm:gap-3">
                <img src="{{ asset('images/logo-buriti.png') }}" alt="{{ $product['name'] }}" class="h-9 w-9 object-contain sm:h-10 sm:w-10">
                <div class="min-w-0 leading-tight">
                    <span class="font-display text-sm font-bold tracking-[0.12em] text-snow sm:text-base">{{ $product['name'] }}</span>
                    <p class="truncate text-[11px] uppercase tracking-[0.18em] text-mist">{{ $product['tagline'] }}</p>
                </div>
            </a>

            <nav class="hidden items-center gap-1 text-sm font-medium text-mist xl:flex" data-site-nav>
                <a href="{{ $sectionHref('metodo') }}">Fluxo</a>
                <a href="{{ $sectionHref('servicos') }}">Serviços</a>
                <a href="{{ $sectionHref('expertise') }}">Experiência</a>
                <a href="{{ $sectionHref('projetos') }}">Portfólio</a>
                <a href="{{ $sectionHref('equipe') }}">Equipe</a>
                <a href="{{ $sectionHref('contato') }}">Contato</a>
            </nav>

            <div class="flex items-center gap-2">
                <button
                    type="button"
                    data-theme-toggle
                    class="site-theme-btn"
                    aria-label="Ativar modo escuro"
                    aria-pressed="false"
                    title="Modo escuro"
                >
                    <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36 6.36-1.42-1.42M7.05 7.05 5.64 5.64m12.72 0-1.41 1.41M7.05 16.95l-1.41 1.41M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z"/></svg>
                    <svg class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 14.3A8.1 8.1 0 1 1 9.7 3 6.5 6.5 0 0 0 21 14.3z"/></svg>
                </button>

                <x-site.admin-link
                    class="site-theme-btn"
                    aria-label="{{ auth()->check() ? 'Abrir painel admin' : 'Área admin' }}"
                    title="{{ auth()->check() ? 'Painel admin' : 'Área admin' }}"
                >
                    <x-ui.icon name="dashboard" class="h-4 w-4" />
                </x-site.admin-link>

                <a
                    href="{{ $sectionHref('contato') }}"
                    class="site-cta"
                >Pedir proposta</a>

                <button
                    type="button"
                    class="inline-flex site-icon-btn xl:hidden"
                    data-nav-toggle
                    aria-expanded="false"
                    aria-controls="mobile-nav"
                    aria-label="Abrir menu"
                >
                    <svg data-nav-icon="open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    <svg data-nav-icon="close" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 6L12 12M18 6L6 18"/></svg>
                </button>
            </div>
        </div>

        <div id="mobile-nav" class="hidden border-t border-line xl:hidden" data-nav-panel hidden>
            <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 text-sm sm:px-6">
                <a href="{{ $sectionHref('metodo') }}" class="rounded-sm px-3 py-3 text-mist hover:bg-ink hover:text-snow" data-nav-close>Fluxo</a>
                <a href="{{ $sectionHref('servicos') }}" class="rounded-sm px-3 py-3 text-mist hover:bg-ink hover:text-snow" data-nav-close>Serviços</a>
                <a href="{{ $sectionHref('expertise') }}" class="rounded-sm px-3 py-3 text-mist hover:bg-ink hover:text-snow" data-nav-close>Experiência</a>
                <a href="{{ $sectionHref('projetos') }}" class="rounded-sm px-3 py-3 text-mist hover:bg-ink hover:text-snow" data-nav-close>Portfólio</a>
                <a href="{{ $sectionHref('equipe') }}" class="rounded-sm px-3 py-3 text-mist hover:bg-ink hover:text-snow" data-nav-close>Equipe</a>
                <a href="{{ $sectionHref('contato') }}" class="rounded-sm px-3 py-3 text-mist hover:bg-ink hover:text-snow" data-nav-close>Contato</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <a
        href="{{ $sectionHref('contato') }}"
        class="mobile-proposal-fab inline-flex xl:!hidden"
        aria-label="Pedir proposta"
        data-mobile-proposal-fab
    >
        <x-ui.icon name="message" class="h-5 w-5" />
        <span>Pedir proposta</span>
    </a>

    <button
        type="button"
        class="back-to-top"
        data-back-to-top
        aria-label="Voltar ao topo"
        title="Voltar ao topo"
        hidden
    >
        <x-ui.icon name="arrow-up" class="h-5 w-5" />
    </button>

    <footer class="site-footer border-t border-line">
        <div class="mx-auto grid max-w-7xl grid-cols-2 gap-6 px-4 py-7 sm:gap-8 sm:px-6 md:grid-cols-3 lg:px-8">
            <div class="col-span-2 md:col-span-1">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-buriti.png') }}" alt="" class="h-9 w-9 object-contain">
                    <span class="font-display text-lg font-bold tracking-wide">{{ $product['name'] }}</span>
                </div>
                <p class="mt-3 max-w-sm text-sm leading-relaxed text-mist">Software, dados e indicadores para operações que precisam de resultado claro — da proposta ao dia a dia.</p>
            </div>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-mist">Navegação</p>
                <div class="mt-2 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-sm text-mist">
                    <a href="{{ route('privacy') }}" class="hover:text-snow">Privacidade</a>
                    <span aria-hidden="true">·</span>
                    <a href="{{ route('cookies') }}" class="hover:text-snow">Cookies</a>
                </div>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-mist">Conta e redes</p>
                <div class="mt-3 space-y-3">
                    <x-site.admin-link class="inline-flex text-sm font-semibold text-brand-bright hover:text-snow">
                        @auth Abrir painel admin @else Área admin @endauth
                    </x-site.admin-link>
                    <x-site.contact-icons
                        :linkedin="$linkedinUrl ?? null"
                        :github="$githubUrl ?? null"
                        :telegram="$telegramUrl ?? null"
                        :telegram-handle="$telegramHandle ?? null"
                    />
                </div>
            </div>
        </div>
        <div class="site-footer__legal border-t border-line px-4 py-3 text-center text-xs text-mist/80 sm:px-6">
            <p>© {{ date('Y') }} {{ $product['name'] }} — {{ $product['tagline'] }}</p>
            <p class="mt-1.5">
                Desenvolvido e mantido por <span class="text-snow">{{ $product['name'] }}</span>
                ·
                <a href="https://buriti.dev.br" class="hover:text-snow">buriti.dev.br</a>
            </p>
            <p class="mt-2 flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
                <a href="{{ route('privacy') }}" class="hover:text-snow">Política de Privacidade</a>
                <span aria-hidden="true">·</span>
                <a href="{{ route('cookies') }}" class="hover:text-snow">Política de Cookies</a>
                <span aria-hidden="true">·</span>
                <span>LGPD</span>
            </p>
            @php
                $varsenneVerifyUrl = config('buriti.varsenne.verify_url');
                $varsenneBadgeUrl = config('buriti.varsenne.badge_url');
            @endphp
            @if(filled($varsenneVerifyUrl) && filled($varsenneBadgeUrl))
                <a
                    href="{{ $varsenneVerifyUrl }}"
                    class="site-varsenne-seal"
                    target="_blank"
                    rel="noopener"
                    aria-label="Selo Varsenne: verificado e monitorado 24/7. Abrir verificação pública"
                >
                    <img
                        src="{{ $varsenneBadgeUrl }}?theme=light"
                        alt="Selo Varsenne"
                        class="site-varsenne-seal__img site-varsenne-seal__img--light"
                        width="260"
                        height="54"
                        loading="lazy"
                        decoding="async"
                    >
                    <img
                        src="{{ $varsenneBadgeUrl }}"
                        alt="Selo Varsenne"
                        class="site-varsenne-seal__img site-varsenne-seal__img--dark"
                        width="260"
                        height="54"
                        loading="lazy"
                        decoding="async"
                    >
                </a>
            @endif
        </div>
        @isset($runtimeVersions)
            <div class="site-footer__meta">
                <ul class="site-versions" aria-label="Versões do sistema">
                    <li>
                        <span>PHP</span>
                        {{ $runtimeVersions['php'] }}
                    </li>
                    <li>
                        <span>Laravel</span>
                        {{ $runtimeVersions['laravel'] }}
                    </li>
                    <li>
                        <span>Sistema</span>
                        <x-product.release as="short" />
                    </li>
                </ul>
            </div>
        @endisset
    </footer>

    <x-site.cookie-banner />
</div>
@endsection
