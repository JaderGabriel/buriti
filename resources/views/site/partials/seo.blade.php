@php
    $seo = $seo ?? app(\App\Support\SiteSeo::class)->document();
@endphp
<meta name="description" content="{{ $seo['description'] }}">
<meta name="robots" content="{{ $seo['robots'] }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">
<link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('seo.sitemap') }}">
<meta property="og:type" content="{{ $seo['og_type'] }}">
<meta property="og:locale" content="{{ $seo['locale'] }}">
<meta property="og:site_name" content="{{ $seo['site_name'] }}">
<meta property="og:title" content="{{ $seo['title'] }}">
<meta property="og:description" content="{{ $seo['description'] }}">
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:image" content="{{ $seo['og_image'] }}">
<meta property="og:image:alt" content="{{ $seo['og_image_alt'] }}">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $seo['title'] }}">
<meta name="twitter:description" content="{{ $seo['description'] }}">
<meta name="twitter:image" content="{{ $seo['og_image'] }}">
<script type="application/ld+json">{!! $seo['json_ld'] !!}</script>
