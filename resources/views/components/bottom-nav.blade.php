@php
    $isHome = request()->routeIs('home');
    $isServices = request()->routeIs('services.*');
    $isPortfolio = request()->routeIs('gallery');
    $isPricing = request()->routeIs('pricing');
    $isBook = request()->routeIs('contact');
@endphp

<nav
    x-data
    x-show="!($store.ui && $store.ui.overlayOpen)"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="translate-y-full opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="translate-y-0 opacity-100"
    x-transition:leave-end="translate-y-full opacity-0"
    aria-label="{{ __('messages.mobile_navigation') }}"
    class="lg:hidden fixed inset-x-0 bottom-0 z-[45] bg-dark/95 backdrop-blur-xl border-t border-white/10 pb-safe"
>
    <div class="grid grid-cols-5 h-16 max-w-lg mx-auto px-1">
        <a
            href="{{ route('home') }}"
            aria-current="{{ $isHome ? 'page' : 'false' }}"
            class="flex flex-col items-center justify-center gap-1 min-h-[48px] rounded-xl transition-colors {{ $isHome ? 'text-accent' : 'text-gray-400 hover:text-primary' }}"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ $isHome ? '2.2' : '1.75' }}" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z"/>
            </svg>
            <span class="text-[11px] font-medium leading-none truncate max-w-full">{{ __('messages.nav_home') }}</span>
        </a>

        <a
            href="{{ route('services.index') }}"
            aria-current="{{ $isServices ? 'page' : 'false' }}"
            class="flex flex-col items-center justify-center gap-1 min-h-[48px] rounded-xl transition-colors {{ $isServices ? 'text-accent' : 'text-gray-400 hover:text-primary' }}"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ $isServices ? '2.2' : '1.75' }}" d="M3 9a2 2 0 012-2h2l1.5-2h7L17 7h2a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                <circle cx="12" cy="13" r="3" stroke-width="{{ $isServices ? '2.2' : '1.75' }}"/>
            </svg>
            <span class="text-[11px] font-medium leading-none truncate max-w-full">{{ __('messages.nav_services') }}</span>
        </a>

        <a
            href="{{ route('gallery') }}"
            aria-current="{{ $isPortfolio ? 'page' : 'false' }}"
            class="flex flex-col items-center justify-center gap-1 min-h-[48px] rounded-xl transition-colors {{ $isPortfolio ? 'text-accent' : 'text-gray-400 hover:text-primary' }}"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ $isPortfolio ? '2.2' : '1.75' }}" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="text-[11px] font-medium leading-none truncate max-w-full">{{ __('messages.nav_portfolio') }}</span>
        </a>

        <a
            href="{{ route('pricing') }}"
            aria-current="{{ $isPricing ? 'page' : 'false' }}"
            class="flex flex-col items-center justify-center gap-1 min-h-[48px] rounded-xl transition-colors {{ $isPricing ? 'text-accent' : 'text-gray-400 hover:text-primary' }}"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ $isPricing ? '2.2' : '1.75' }}" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            <span class="text-[11px] font-medium leading-none truncate max-w-full">{{ __('messages.nav_pricing') }}</span>
        </a>

        <a
            href="{{ route('contact') }}"
            aria-current="{{ $isBook ? 'page' : 'false' }}"
            class="flex flex-col items-center justify-center gap-1 min-h-[48px] rounded-xl transition-colors {{ $isBook ? 'text-accent' : 'text-accent/90 hover:text-accent' }}"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="text-[11px] font-semibold leading-none truncate max-w-full">{{ __('messages.nav_book') }}</span>
        </a>
    </div>
</nav>
