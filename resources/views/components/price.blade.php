<span
    {{ $attributes->merge(['class' => 'inline-flex items-baseline gap-1']) }}
    x-data="{ oldAmount: @js($rawOldAmount) }"
    :dir="$store.currency && $store.currency.isPrefix() ? 'ltr' : null"
    @if($parts['position'] === 'prefix') dir="ltr" @endif
><span
    @if($symbolClass !== '') class="{{ $symbolClass }}" @endif
    @if($parts['position'] !== 'prefix') x-cloak @endif
    x-show="$store.currency && $store.currency.isPrefix()"
    x-text="$store.currency ? $store.currency.unit() : @js($parts['symbol'])"
>{{ $parts['position'] === 'prefix' ? $parts['symbol'] : '' }}</span><span
    dir="ltr"
    @if($numberClass !== '') class="{{ $numberClass }}" @endif
    x-text="$store.currency ? $store.currency.formatNumberFromOld(oldAmount) : @js($parts['number'])"
>{{ $parts['number'] }}</span><span
    @if($symbolClass !== '') class="{{ $symbolClass }}" @endif
    @if($parts['position'] === 'prefix') x-cloak @endif
    x-show="!$store.currency || !$store.currency.isPrefix()"
    x-text="$store.currency ? $store.currency.unit() : @js($parts['symbol'])"
>{{ $parts['position'] === 'suffix' ? $parts['symbol'] : '' }}</span></span>
