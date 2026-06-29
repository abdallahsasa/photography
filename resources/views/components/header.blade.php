<header class="fixed w-full top-0 z-50 transition-all duration-300 bg-white shadow-sm py-3"
    x-data="{ mobileMenuOpen: false }">
    <div class="container mx-auto px-4 md:px-8 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-2 rtl:space-x-reverse z-50">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 md:h-12 w-auto transition-transform hover:scale-105 duration-300">
            @else
                <span class="font-serif text-2xl font-bold tracking-widest uppercase text-primary">
                    {{ \App\Models\WebsiteSetting::first()->site_name ?? config('app.name') }}
                </span>
            @endif
        </a>

        <!-- Desktop Navigation -->
        <nav
            class="hidden md:flex items-center space-x-6 rtl:space-x-reverse font-medium text-sm tracking-wide text-secondary">
            <a href="{{ route('home') }}" class="hover:text-accent transition-colors">{{ __('messages.home') }}</a>
            <a href="{{ route('services.index') }}"
                class="hover:text-accent transition-colors">{{ __('messages.services') }}</a>
            <a href="{{ route('gallery') }}"
                class="hover:text-accent transition-colors">{{ __('messages.gallery') }}</a>
            <a href="{{ route('pricing') }}"
                class="hover:text-accent transition-colors">{{ __('messages.pricing') }}</a>
            <a href="{{ route('about') }}" class="hover:text-accent transition-colors">{{ __('messages.about') }}</a>
            <a href="{{ route('contact') }}"
                class="hover:text-accent transition-colors">{{ __('messages.contact') }}</a>

            <span class="h-5 w-[1px] bg-gray-200"></span>

            <!-- Social Icons Inline -->
            @php $settings = \App\Models\WebsiteSetting::first(); @endphp
            @if($settings?->phone)
                <a href="tel:{{ $settings->phone }}" class="flex items-center space-x-1 hover:text-accent transition-colors text-xs text-gray-500 font-normal">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <span class="hidden lg:inline">Call Us</span>
                </a>
            @endif
            @if($settings?->facebook_link)
                <a href="{{ $settings->facebook_link }}" target="_blank" class="flex items-center space-x-1 hover:text-accent transition-colors text-xs text-gray-500 font-normal">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                    <span class="hidden lg:inline">Facebook</span>
                </a>
            @endif
            @if($settings?->instagram_link)
                <a href="{{ $settings->instagram_link }}" target="_blank" class="flex items-center space-x-1 hover:text-accent transition-colors text-xs text-gray-500 font-normal">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37zM17.5 6.5h.01"/></svg>
                    <span class="hidden lg:inline">Instagram</span>
                </a>
            @endif
            @if($settings?->whatsapp_number)
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp_number) }}" target="_blank" class="flex items-center space-x-1 hover:text-accent transition-colors text-xs text-gray-500 font-normal">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 2.51 1.411 4.29 1.412 5.51-.001 9.99-4.48 9.993-9.99.002-2.67-1.037-5.18-2.92-7.065C16.03 1.626 13.52 1.002 10.9 1c-5.51.001-9.99 4.48-9.993 9.99-.001 2.015.528 3.99 1.538 5.748l-.997 3.646 3.738-.98z"/></svg>
                    <span class="hidden lg:inline">WhatsApp</span>
                </a>
            @endif

            <span class="h-5 w-[1px] bg-gray-200"></span>

            <!-- Language Switcher -->
            <div class="relative group">
                <button
                    class="flex items-center space-x-1 rtl:space-x-reverse hover:text-accent transition-colors focus:outline-none">
                    <span>{{ strtoupper(app()->getLocale()) }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div
                    class="absolute top-full right-0 mt-2 w-32 bg-white border border-gray-100 shadow-xl rounded-md overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 text-secondary">
                    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                        <a rel="alternate" hreflang="{{ $localeCode }}"
                            href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                            class="block px-4 py-2 text-sm hover:bg-gray-50 hover:text-accent">
                            {{ $properties['native'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- CTA -->
            <a href="{{ route('contact') }}"
                class="px-6 py-2 rounded-full font-bold transition-all duration-300 text-center bg-primary text-white hover:bg-accent">
                {{ __('messages.book_now') }}
            </a>
        </nav>

        <!-- Mobile Menu Button -->
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden z-50 focus:outline-none text-primary">
            <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
            <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <!-- Mobile Navigation -->
        <div x-show="mobileMenuOpen" x-cloak
            class="fixed inset-0 bg-white z-40 flex flex-col justify-center items-center space-y-6 text-xl text-secondary"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4">

            <a @click="mobileMenuOpen = false" href="{{ route('home') }}"
                class="hover:text-accent transition-colors">{{ __('messages.home') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('services.index') }}"
                class="hover:text-accent transition-colors">{{ __('messages.services') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('gallery') }}"
                class="hover:text-accent transition-colors">{{ __('messages.gallery') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('pricing') }}"
                class="hover:text-accent transition-colors">{{ __('messages.pricing') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('about') }}"
                class="hover:text-accent transition-colors">{{ __('messages.about') }}</a>
            <a @click="mobileMenuOpen = false" href="{{ route('contact') }}"
                class="hover:text-accent transition-colors">{{ __('messages.contact') }}</a>

            <div class="flex space-x-4 rtl:space-x-reverse mt-4">
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <a rel="alternate" hreflang="{{ $localeCode }}"
                        href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                        class="text-sm border border-gray-200 px-3 py-1 rounded-full hover:border-accent hover:text-accent {{ app()->getLocale() === $localeCode ? 'bg-primary text-white border-primary' : 'text-gray-600' }}">
                        {{ strtoupper($localeCode) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</header>
<!-- Spacer to prevent content from hiding under fixed header -->
<div class="h-16 md:h-20"></div>