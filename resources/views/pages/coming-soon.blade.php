<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    @php
        $settings = \App\Models\WebsiteSetting::first();
        $siteName = $settings->site_name ?? config('app.name', 'Photography Portfolio');
    @endphp

    <title>Coming Soon | {{ $siteName }}</title>
    
    <!-- Primary Meta Tags -->
    <meta name="title" content="Coming Soon | {{ $siteName }}">
    <meta name="description" content="We are currently working on a beautiful new experience for you. Please check back soon!">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#111827">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700|playfair-display:400,600,700" rel="stylesheet" />

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-200 bg-gray-900 min-h-screen flex flex-col justify-center items-center relative overflow-hidden">

    <!-- Background Decoration -->
    <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-primary/30 to-transparent"></div>
        <div class="absolute bottom-0 right-0 w-3/4 h-3/4 bg-gradient-to-tl from-accent/20 to-transparent rounded-full blur-3xl transform translate-x-1/3 translate-y-1/3"></div>
    </div>

    <div class="z-10 text-center px-4 md:px-8 max-w-4xl mx-auto flex flex-col items-center">
        <!-- Logo -->
        <div class="mb-12">
            @if($settings && file_exists(public_path('images/logo.png')))
                <!-- A signature logo looks good inverted on dark background, we can use CSS filter if it's black -->
                <img src="{{ asset('images/logo.png') }}" alt="{{ $siteName }} Logo" class="h-20 md:h-28 lg:h-36 w-auto object-contain mx-auto invert opacity-90 transition-transform hover:scale-105 duration-500">
            @else
                <span class="font-serif text-4xl md:text-5xl font-bold tracking-widest uppercase text-white">
                    {{ $siteName }}
                </span>
            @endif
        </div>

        <!-- Typography -->
        <h1 class="text-4xl md:text-6xl font-serif font-semibold mb-6 tracking-wide text-white">
            {{ __('Something Beautiful is Coming') }}
        </h1>
        
        <p class="text-lg md:text-xl text-gray-400 mb-10 max-w-2xl mx-auto leading-relaxed">
            {{ __('We are currently crafting a new digital experience. We will be launching very soon. Thank you for your patience!') }}
        </p>
        
        <div class="w-24 h-1 bg-gradient-to-r from-primary to-accent mx-auto mb-12 rounded-full"></div>

        <!-- Social Icons -->
        @if($settings)
            <div class="flex items-center justify-center gap-6">
                @if($settings->facebook_link)
                    <a href="{{ $settings->facebook_link }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors duration-300 transform hover:scale-110">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                    </a>
                @endif
                @if($settings->instagram_link)
                    <a href="{{ $settings->instagram_link }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors duration-300 transform hover:scale-110">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zM17.5 6.5h.01"/></svg>
                    </a>
                @endif
                @if($settings->tiktok_link)
                    <a href="{{ $settings->tiktok_link }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition-colors duration-300 transform hover:scale-110">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.12-3.44-3.17-3.43-5.57.04-3.33 3.11-6.12 6.5-5.67.13.02.27.05.41.08v4.06c-1.04-.43-2.31-.22-3.05.61-.75.82-.76 2.15-.06 2.98.71.86 1.96 1.05 2.93.5.76-.41 1.25-1.18 1.3-2.07.13-2.73.06-5.45.09-8.18-.01-3.23.01-6.46-.02-9.69z"/></svg>
                    </a>
                @endif
            </div>
        @endif
    </div>

</body>
</html>
