<!-- Language Switcher -->
<div class="relative" x-data="{ langOpen: false }" @click.outside="langOpen = false" @keydown.escape.window="langOpen = false">
    <button
        type="button"
        @click="langOpen = !langOpen"
        :aria-expanded="langOpen ? 'true' : 'false'"
        aria-haspopup="menu"
        aria-label="{{ __('messages.select_language') }}"
        class="flex items-center gap-1 min-h-[44px] px-2.5 py-1 rounded-full border border-white/10 bg-white/[0.03] hover:border-accent/50 hover:text-accent transition-colors text-gray-300 text-xs xl:text-sm"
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
        class="absolute top-full start-0 lg:start-auto lg:end-0 mt-2 w-36 bg-card/95 backdrop-blur-xl border border-white/10 shadow-2xl rounded-xl overflow-hidden py-1.5 z-50"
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
