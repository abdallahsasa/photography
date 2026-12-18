<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
        $siteName = $settings->site_name ?? config('app.name', 'Photography Portfolio');
        $defaultTitle = $settings->default_seo_title ?? $siteName;
        $defaultDesc = $settings->default_seo_description ?? 'Professional Photography Services';
        $logoUrl = ($settings && $settings->hasMedia('logo')) ? $settings->getFirstMediaUrl('logo') : asset('images/logo.png');
    @endphp

    <link rel="icon" href="{{ $logoUrl }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">

    <title>@yield('title', $defaultTitle)</title>

    <!-- Primary Meta Tags -->
    <meta name="title" content="@yield('title', $defaultTitle)">
    <meta name="description" content="@yield('meta_description', $defaultDesc)">
    <meta name="keywords" content="@yield('meta_keywords', 'photography, professional photography, photos, gallery, services')">
    <meta name="author" content="{{ $siteName }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="theme-color" content="#0a0a0a">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Hreflang Alternates -->
    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <link rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
    @endforeach

    <!-- Open Graph / WhatsApp / Social -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $defaultTitle)">
    <meta property="og:description" content="@yield('meta_description', $defaultDesc)">
    <meta property="og:image" content="@yield('meta_image', $logoUrl)">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', $defaultTitle)">
    <meta name="twitter:description" content="@yield('meta_description', $defaultDesc)">
    <meta name="twitter:image" content="@yield('meta_image', $logoUrl)">

    <!-- Structured Data (Verified Business Info Only) -->
    @php
        $jsonLd = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => $siteName,
            'url' => url('/'),
            'image' => $logoUrl,
            'telephone' => $settings?->phone,
            'email' => $settings?->email,
            'address' => $settings?->address ? ['@type' => 'PostalAddress', 'addressLocality' => $settings->address] : null,
            'sameAs' => array_values(array_filter([
                $settings?->instagram_link,
                $settings?->facebook_link,
                $settings?->tiktok_link,
            ])),
        ]);
    @endphp
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700|inter:400,500,600,700|playfair-display:500,600,700&display=swap" rel="stylesheet" />

    <!-- Currency Configuration (hydrated before Alpine starts to avoid price flash) -->
    <script>
        window.__CURRENCY_CONFIG__ = @json(app(\App\Services\CurrencyService::class)->getFrontendConfig());
    </script>

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="font-sans antialiased text-secondary bg-dark min-h-dvh flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-[70] focus:rounded-full focus:bg-accent focus:px-4 focus:py-2 focus:text-dark focus:font-semibold">
        {{ __('messages.skip_to_content') }}
    </a>

    @unless(request()->routeIs('home'))
        <x-christmas-effect />
    @endunless
    <x-header />

    <main id="main-content" class="flex-grow pb-20 lg:pb-0">
        @yield('content')
    </main>

    <x-footer />
    <x-whatsapp-button />
    <x-bottom-nav />
    <x-booking-sheet />

    @stack('scripts')
</body>
</html>
