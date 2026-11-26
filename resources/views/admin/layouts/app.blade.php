<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <script src="{{ asset('assets/lazy/theme.js') }}"></script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/lazy/app.css', 'resources/js/lazy/app.js'])
    @stack('styles')
</head>
<body class="min-h-dvh bg-canvas font-sans text-primary antialiased selection:bg-accent selection:text-accent-foreground">
    @yield('content')
    {{ $slot ?? '' }}

    @stack('scripts')
</body>
</html>
