<header class="fixed w-full top-0 z-50 transition-all duration-300" 
        x-data="{ scrolled: false, mobileMenuOpen: false }" 
        @scroll.window="scrolled = (window.pageYOffset > 20)" 
        :class="{
            'bg-white shadow-md py-3': scrolled || !request()->routeIs('home'), 
            'bg-transparent py-5': !scrolled && request()->routeIs('home')
        }">
    <div class="container mx-auto px-4 md:px-8 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-2 rtl:space-x-reverse z-50">
            <span class="font-serif text-2xl font-bold tracking-widest uppercase transition-colors duration-300"
                  :class="{'text-primary': scrolled || !request()->routeIs('home'), 'text-white': !scrolled && request()->routeIs('home')}">
                {{ \App\Models\WebsiteSetting::first()->site_name ?? config('app.name') }}
            </span>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center space-x-8 rtl:space-x-reverse font-medium text-sm tracking-wide transition-colors duration-300"
             :class="{'text-secondary': scrolled || !request()->routeIs('home'), 'text-white/90': !scrolled && request()->routeIs('home')}">
            <a href="{{ route('home') }}" class="hover:text-accent transition-colors">{{ __('messages.home') }}</a>
            <a href="{{ route('services.index') }}" class="hover:text-accent transition-colors">{{ __('messages.services') }}</a>
            <a href="{{ route('gallery') }}" class="hover:text-accent transition-colors">{{ __('messages.gallery') }}</a>
            <a href="{{ route('pricing') }}" class="hover:text-accent transition-colors">{{ __('messages.pricing') }}</a>
            <a href="{{ route('about') }}" class="hover:text-accent transition-colors">{{ __('messages.about') }}</a>
            <a href="{{ route('contact') }}" class="hover:text-accent transition-colors">{{ __('messages.contact') }}</a>
            
            <!-- Language Switcher -->
            <div class="relative group">
                <button class="flex items-center space-x-1 rtl:space-x-reverse hover:text-accent transition-colors focus:outline-none">
                    <span>{{ strtoupper(app()->getLocale()) }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="absolute top-full right-0 mt-2 w-32 bg-white border border-gray-100 shadow-xl rounded-md overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 text-secondary">
                    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        <a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}" class="block px-4 py-2 text-sm hover:bg-gray-50 hover:text-accent">
                            {{ $properties['native'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- CTA -->
            <a href="{{ route('contact') }}" class="px-6 py-2 rounded-full font-bold transition-all duration-300 text-center"
               :class="{
                   'bg-primary text-white hover:bg-accent': scrolled || !request()->routeIs('home'),
                   'bg-white text-primary hover:bg-accent hover:text-white': !scrolled && request()->routeIs('home')
               }">
                {{ __('messages.book_now') }}
            </a>
        </nav>

        <!-- Mobile Menu Button -->
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden z-50 focus:outline-none transition-colors duration-300"
                :class="{'text-primary': scrolled || !request()->routeIs('home') || mobileMenuOpen, 'text-white': !scrolled && request()->routeIs('home') && !mobileMenuOpen}">
            <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <!-- Mobile Navigation -->
        <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 bg-white z-40 flex flex-col justify-center items-center space-y-6 text-xl text-secondary"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4">
            
            <a @click="mobileMenuOpen = false" href="{{ route('home') }}" class="hover:text-accent transition-colors">{{ __('messages.home') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('services.index') }}" class="hover:text-accent transition-colors">{{ __('messages.services') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('gallery') }}" class="hover:text-accent transition-colors">{{ __('messages.gallery') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('pricing') }}" class="hover:text-accent transition-colors">{{ __('messages.pricing') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('about') }}" class="hover:text-accent transition-colors">{{ __('messages.about') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('contact') }}" class="hover:text-accent transition-colors">{{ __('messages.contact') }}</a>
            
            <div class="flex space-x-4 rtl:space-x-reverse mt-4">
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <a rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}" class="text-sm border border-gray-200 px-3 py-1 rounded-full hover:border-accent hover:text-accent {{ app()->getLocale() === $localeCode ? 'bg-primary text-white border-primary' : 'text-gray-600' }}">
                        {{ strtoupper($localeCode) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</header>
<!-- Spacer to prevent content from hiding under fixed header (hidden on homepage) -->
@if(!request()->routeIs('home'))
    <div class="h-20"></div>
@endif
