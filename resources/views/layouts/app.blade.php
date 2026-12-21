<!DOCTYPE html>
<html lang="pt-BR" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(request()->routeIs('home'))
        <meta name="varsenne-site-verification" content="varsenne-e8e4345d20e106f48f60f2c78f94720c">
    @endif
    <title>@yield('title', $product['name'].' — '.$product['tagline'])</title>
    @unless(request()->routeIs('home', 'privacy', 'cookies'))
        <meta name="robots" content="noindex, nofollow">
    @endunless
    @stack('head')
    <link rel="icon" href="{{ asset('images/logo-buriti.png') }}" type="image/png">
    <script>
        (() => {
            const theme = localStorage.getItem('buriti-theme');
            const dark = theme ? theme === 'dark' : false;
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.classList.toggle('light', !dark);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden">
    @yield('body')
</body>
</html>
