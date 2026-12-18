@props(['variant' => 'desktop'])

@php
    $currencyConfig = app(\App\Services\CurrencyService::class)->getFrontendConfig();
    $currentCode = $currencyConfig['current'];
    $currencies = $currencyConfig['currencies'];
@endphp

@if($variant === 'mobile')
    <div class="w-full max-w-xs pt-2" role="group" aria-label="{{ __('messages.select_currency') }}">
        <p class="text-xs uppercase tracking-widest text-gray-500 text-center mb-2.5">{{ __('messages.select_currency') }}</p>
        <div class="flex flex-wrap justify-center gap-2">
            @foreach($currencies as $code => $meta)
                <button
                    type="button"
                    @if(! $meta['available']) disabled aria-disabled="true" @endif
                    @click="$store.currency && $store.currency.setCurrency('{{ $code }}')"
                    :aria-pressed="$store.currency ? ($store.currency.current === '{{ $code }}' ? 'true' : 'false') : '{{ $currentCode === $code ? 'true' : 'false' }}'"
                    :class="$store.currency && $store.currency.current === '{{ $code }}'
                        ? 'bg-accent text-dark border-accent font-semibold'
                        : ({{ $meta['available'] ? 'true' : 'false' }}
                            ? 'text-gray-300 border-white/15 hover:border-accent hover:text-accent'
                            : 'text-gray-600 border-white/5 opacity-50 cursor-not-allowed')"
                    class="text-xs px-3 py-1.5 rounded-full border transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-accent/60 {{ $currentCode === $code ? 'bg-accent text-dark border-accent font-semibold' : ($meta['available'] ? 'text-gray-300 border-white/15' : 'text-gray-600 border-white/5 opacity-50 cursor-not-allowed') }}"
                >
                    <span>{{ $meta['label'] }}</span>
                    @if(! $meta['available'])
                        <span class="ms-1 text-[10px] opacity-75">({{ __('messages.currency_unavailable') }})</span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>
@else
    <div
        class="relative"
        x-data="{
            open: false,
            activeIndex: 0,
            codes: @js(array_keys($currencies)),
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    const idx = this.codes.indexOf(this.$store.currency?.current);
                    this.activeIndex = idx >= 0 ? idx : 0;
                    this.$nextTick(() => this.focusItem(this.activeIndex));
                }
            },
            close(returnFocus = false) {
                this.open = false;
                if (returnFocus) {
                    this.$nextTick(() => this.$refs.trigger?.focus());
                }
            },
            focusItem(index) {
                const items = this.$refs.menu?.querySelectorAll('[role=menuitem]:not([disabled])');
                if (!items || !items.length) return;
                const bounded = ((index % items.length) + items.length) % items.length;
                this.activeIndex = bounded;
                items[bounded]?.focus();
            },
            select(code) {
                if (this.$store.currency && this.$store.currency.isAvailable(code)) {
                    this.$store.currency.setCurrency(code);
                    this.close(true);
                }
            }
        }"
        @click.outside="close(false)"
        @keydown.escape.window="if (open) close(true)"
    >
        <button
            type="button"
            x-ref="trigger"
            @click="toggle()"
            @keydown.arrow-down.prevent="if (!open) { toggle(); } else { focusItem(activeIndex + 1); }"
            @keydown.arrow-up.prevent="if (!open) { toggle(); } else { focusItem(activeIndex - 1); }"
            :aria-expanded="open ? 'true' : 'false'"
            aria-haspopup="menu"
            aria-label="{{ __('messages.select_currency') }}"
            class="flex items-center gap-1.5 {{ $variant === 'header' ? 'min-h-[44px] px-2' : 'px-2.5' }} py-1 rounded-full border border-white/10 bg-white/[0.03] hover:border-accent/50 hover:text-accent transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-accent/50 text-gray-300 text-xs xl:text-sm whitespace-nowrap"
        >
            <svg class="w-3.5 h-3.5 text-accent/90 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span x-text="$store.currency ? $store.currency.activeMeta().short : @js($currencies[$currentCode]['short'])">
                {{ $currencies[$currentCode]['short'] }}
            </span>
            <svg
                class="w-3.5 h-3.5 transition-transform duration-200 flex-shrink-0"
                :class="open ? 'rotate-180 text-accent' : ''"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                aria-hidden="true"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>

        <div
            x-ref="menu"
            x-show="open"
            x-cloak
            role="menu"
            aria-label="{{ __('messages.select_currency') }}"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
            class="absolute top-full {{ $variant === 'header' ? '-end-20' : 'end-0' }} mt-2 w-52 bg-card/95 backdrop-blur-xl border border-white/10 shadow-2xl rounded-xl overflow-hidden py-1.5 z-50"
        >
            @foreach($currencies as $code => $meta)
                <button
                    type="button"
                    role="menuitem"
                    @if(! $meta['available']) disabled aria-disabled="true" @endif
                    @click="select('{{ $code }}')"
                    @keydown.arrow-down.prevent="focusItem(activeIndex + 1)"
                    @keydown.arrow-up.prevent="focusItem(activeIndex - 1)"
                    @keydown.enter.prevent="select('{{ $code }}')"
                    @keydown.space.prevent="select('{{ $code }}')"
                    class="w-full min-h-[44px] flex items-center justify-between gap-2 px-3.5 py-2 text-start text-sm transition-colors duration-150 focus:outline-none {{ $meta['available'] ? 'hover:bg-white/5 hover:text-accent focus:bg-white/5 focus:text-accent cursor-pointer' : 'text-gray-600 opacity-50 cursor-not-allowed' }}"
                    :class="$store.currency && $store.currency.current === '{{ $code }}' ? 'text-accent bg-accent/10 font-medium' : ({{ $meta['available'] ? 'true' : 'false' }} ? 'text-gray-300' : 'text-gray-600')"
                >
                    <span class="truncate">{{ $meta['label'] }}</span>
                    @if($meta['available'])
                        <svg
                            x-show="$store.currency && $store.currency.current === '{{ $code }}'"
                            x-cloak
                            class="w-4 h-4 text-accent flex-shrink-0"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                        </svg>
                    @else
                        <span class="text-[10px] text-gray-500 flex-shrink-0">{{ __('messages.currency_unavailable') }}</span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>
@endif
