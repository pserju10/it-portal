<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @PwaHead
    <title>{{ config('app.name', 'IT Department | UCC') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/portal.css', 'resources/js/app.js'])
</head>
<body class="portal-body">
    <a class="skip-link" href="#main-content">Skip to content</a>
    @include('layouts.partials.header')

    @isset($header)
        <div class="page-heading page-container">{{ $header }}</div>
    @endisset

    <main id="main-content" class="site-main auth-content">
        {{ $slot }}
    </main>

    @include('layouts.partials.footer')
    @include('layouts.partials.email-fab')
    @RegisterServiceWorkerScript
</body>
</html>
