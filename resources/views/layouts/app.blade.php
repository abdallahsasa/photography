<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Photography Portfolio'))</title>
    <meta name="description" content="@yield('meta_description', 'Professional Photography Services')">
    
    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', config('app.name', 'Photography Portfolio'))">
    <meta property="og:description" content="@yield('meta_description', '')">
    <meta property="og:image" content="@yield('meta_image', asset('images/default-og.jpg'))">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700|playfair-display:400,600,700" rel="stylesheet" />

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-secondary bg-white min-h-screen flex flex-col">

    <x-header />

    <main class="flex-grow">
        @yield('content')
    </main>

    <x-footer />
    <x-whatsapp-button />

</body>
</html>
