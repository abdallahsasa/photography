@php
    $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
@endphp

<div
    x-data="{
        mobileMenuOpen: false,
        toggleMenu() {
            this.mobileMenuOpen = !this.mobileMenuOpen;
            if (this.mobileMenuOpen) {
                $store.ui && $store.ui.pushOverlay();
                this.$nextTick(() => this.$refs.closeBtn?.focus());
            } else {
                $store.ui && $store.ui.popOverlay();
                this.$nextTick(() => this.$refs.menuBtn?.focus());
            }
        },
        closeMenu() {
            if (!this.mobileMenuOpen) return;
            this.mobileMenuOpen = false;
            $store.ui && $store.ui.popOverlay();
            this.$nextTick(() => this.$refs.menuBtn?.focus());
        }
    }"
    @keydown.escape.window="closeMenu()"
>
    <header class="fixed inset-x-0 top-0 z-40 bg-dark/90 backdrop-blur-lg border-b border-white/5 pt-safe">
        <div class="container-editorial h-16 md:h-20 flex items-center justify-between gap-3">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 z-50 shrink-0" aria-label="{{ $settings->site_name ?? config('app.name') }}">
                @if(file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="{{ $settings->site_name ?? config('app.name') }}" width="140" height="56" class="h-11 sm:h-12 md:h-14 w-auto object-contain transition-transform hover:scale-105 duration-300">
                @else
                    <span class="font-serif text-lg md:text-2xl font-bold tracking-wider uppercase text-primary">
                        {{ $settings->site_name ?? config('app.name') }}
                    </span>
                @endif
            </a>

            <!-- Desktop Navigation -->
            <nav aria-label="{{ __('messages.main_navigation') }}" class="hidden lg:flex items-center gap-4 xl:gap-6 font-medium text-sm xl:text-base text-gray-300">
                <a href="{{ route('home') }}" class="hover:text-accent transition-colors whitespace-nowrap {{ request()->routeIs('home') ? 'text-accent' : '' }}">{{ __('messages.home') }}</a>
                <a href="{{ route('services.index') }}" class="hover:text-accent transition-colors whitespace-nowrap {{ request()->routeIs('services.*') ? 'text-accent' : '' }}">{{ __('messages.services') }}</a>
                <a href="{{ route('gallery') }}" class="hover:text-accent transition-colors whitespace-nowrap {{ request()->routeIs('gallery') ? 'text-accent' : '' }}">{{ __('messages.gallery') }}</a>
                <a href="{{ route('pricing') }}" class="hover:text-accent transition-colors whitespace-nowrap {{ request()->routeIs('pricing') ? 'text-accent' : '' }}">{{ __('messages.pricing') }}</a>
                <a href="{{ route('about') }}" class="hover:text-accent transition-colors whitespace-nowrap {{ request()->routeIs('about') ? 'text-accent' : '' }}">{{ __('messages.about') }}</a>
                <a href="{{ route('contact') }}" class="hover:text-accent transition-colors whitespace-nowrap {{ request()->routeIs('contact') ? 'text-accent' : '' }}">{{ __('messages.contact') }}</a>

                <span class="h-5 w-[1px] bg-white/10" aria-hidden="true"></span>

                <!-- Currency Switcher -->
                <x-currency-switcher />

                <!-- Language Switcher -->
                <div class="relative" x-data="{ langOpen: false }" @click.outside="langOpen = false" @keydown.escape.window="langOpen = false">
                    <button
                        type="button"
                        @click="langOpen = !langOpen"
                        :aria-expanded="langOpen ? 'true' : 'false'"
                        aria-haspopup="menu"
                        aria-label="{{ __('messages.select_language') }}"
                        class="flex items-center gap-1 min-h-[36px] px-2.5 py-1 rounded-full border border-white/10 bg-white/[0.03] hover:border-accent/50 hover:text-accent transition-colors text-gray-300 text-xs xl:text-sm"
                    >
                        <span>{{ strtoupper(app()->getLocale()) }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="langOpen ? 'rotate-180 text-accent' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div
                        x-show="langOpen"
                        x-cloak
                        role="menu"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        class="absolute top-full end-0 mt-2 w-36 bg-card/95 backdrop-blur-xl border border-white/10 shadow-2xl rounded-xl overflow-hidden py-1.5 z-50"
                    >
                        @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                            <a
                                role="menuitem"
                                rel="alternate"
                                hreflang="{{ $localeCode }}"
                                href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                                class="block px-4 py-2 text-sm hover:bg-white/5 hover:text-accent {{ app()->getLocale() === $localeCode ? 'text-accent bg-accent/10 font-medium' : 'text-gray-300' }}"
                            >
                                {{ $properties['native'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- CTA -->
                <a href="{{ route('contact') }}" class="px-5 py-2.5 rounded-full font-semibold transition-colors duration-200 bg-accent text-dark hover:bg-primary whitespace-nowrap text-sm">
                    {{ __('messages.book_now') }}
                </a>
            </nav>

            <!-- Mobile Right Controls: Compact Currency + Menu Button -->
            <div class="flex lg:hidden items-center gap-2">
                <x-currency-switcher />

                <button
                    type="button"
                    x-ref="menuBtn"
                    @click="toggleMenu()"
                    :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
                    aria-controls="mobile-nav-drawer"
                    aria-label="{{ __('messages.open_menu') }}"
                    class="min-w-[48px] min-h-[48px] flex items-center justify-center rounded-xl text-primary hover:text-accent hover:bg-white/5 transition-colors"
                >
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Accessible Mobile Navigation Drawer -->
    <div
        id="mobile-nav-drawer"
        x-show="mobileMenuOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-label="{{ __('messages.main_navigation') }}"
        class="lg:hidden fixed inset-0 z-50 flex flex-col bg-dark/98 backdrop-blur-xl overflow-y-auto pt-safe pb-safe"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
    >
        <!-- Drawer Top Bar -->
        <div class="container-editorial h-16 flex items-center justify-between border-b border-white/10 shrink-0">
            <span class="font-serif text-lg font-bold text-primary">{{ $settings->site_name ?? config('app.name') }}</span>
            <button
                type="button"
                x-ref="closeBtn"
                @click="closeMenu()"
                aria-label="{{ __('messages.close_menu') }}"
                class="min-w-[48px] min-h-[48px] flex items-center justify-center rounded-xl text-gray-300 hover:text-accent hover:bg-white/5 transition-colors"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Drawer Links -->
        <div class="flex-1 flex flex-col items-center justify-center px-6 py-8 space-y-2 text-lg">
            <a @click="closeMenu()" href="{{ route('home') }}" class="w-full max-w-xs text-center py-3 rounded-xl hover:bg-white/5 transition-colors {{ request()->routeIs('home') ? 'text-accent font-semibold bg-accent/10' : 'text-gray-200' }}">{{ __('messages.home') }}</a>
            <a @click="closeMenu()" href="{{ route('services.index') }}" class="w-full max-w-xs text-center py-3 rounded-xl hover:bg-white/5 transition-colors {{ request()->routeIs('services.*') ? 'text-accent font-semibold bg-accent/10' : 'text-gray-200' }}">{{ __('messages.services') }}</a>
            <a @click="closeMenu()" href="{{ route('gallery') }}" class="w-full max-w-xs text-center py-3 rounded-xl hover:bg-white/5 transition-colors {{ request()->routeIs('gallery') ? 'text-accent font-semibold bg-accent/10' : 'text-gray-200' }}">{{ __('messages.gallery') }}</a>
            <a @click="closeMenu()" href="{{ route('pricing') }}" class="w-full max-w-xs text-center py-3 rounded-xl hover:bg-white/5 transition-colors {{ request()->routeIs('pricing') ? 'text-accent font-semibold bg-accent/10' : 'text-gray-200' }}">{{ __('messages.pricing') }}</a>
            <a @click="closeMenu()" href="{{ route('about') }}" class="w-full max-w-xs text-center py-3 rounded-xl hover:bg-white/5 transition-colors {{ request()->routeIs('about') ? 'text-accent font-semibold bg-accent/10' : 'text-gray-200' }}">{{ __('messages.about') }}</a>
            <a @click="closeMenu()" href="{{ route('contact') }}" class="w-full max-w-xs text-center py-3 rounded-xl hover:bg-white/5 transition-colors {{ request()->routeIs('contact') ? 'text-accent font-semibold bg-accent/10' : 'text-gray-200' }}">{{ __('messages.contact') }}</a>

            <!-- Language Switcher -->
            <div class="pt-5 flex items-center justify-center gap-2.5">
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <a
                        rel="alternate"
                        hreflang="{{ $localeCode }}"
                        href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                        class="min-h-[44px] inline-flex items-center px-4 py-2 text-sm border rounded-full transition-colors {{ app()->getLocale() === $localeCode ? 'bg-accent text-dark border-accent font-semibold' : 'text-gray-300 border-white/15 hover:border-accent hover:text-accent' }}"
                    >
                        {{ $properties['native'] }}
                    </a>
                @endforeach
            </div>

            <!-- Mobile Currency Switcher -->
            <x-currency-switcher variant="mobile" />
        </div>
    </div>
</div>

<!-- Spacer matching compact fixed header height -->
<div class="h-16 md:h-20" aria-hidden="true"></div>
