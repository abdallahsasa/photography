@props([
    'package',
    'service',
    'whatsappNumber' => '',
])

@php
    $features = is_array($package->features) ? array_values($package->features) : [];
    $visibleFeatures = array_slice($features, 0, 4);
    $extraFeatures = array_slice($features, 4);
    $addons = $package->relationLoaded('activeAddons') ? $package->activeAddons : $package->activeAddons()->get();
    $addonsPayload = $addons->map(fn ($addon) => [
        'id' => $addon->id,
        'name' => $addon->name,
        'description' => $addon->description,
        'priceOldSyp' => (float) $addon->price,
        'supportsQuantity' => (bool) $addon->supports_quantity,
        'maxQuantity' => (int) ($addon->max_quantity ?: 10),
    ])->values()->all();

    $cleanWa = preg_replace('/[^0-9]/', '', (string) $whatsappNumber);
    $fallbackMsg = __('messages.wa_greeting') . "\n" . __('messages.wa_service_label') . ': ' . $service->title . "\n" . __('messages.wa_package_label') . ': ' . $package->title;
    $directWaUrl = $cleanWa ? "https://wa.me/{$cleanWa}?text=" . rawurlencode($fallbackMsg) : route('contact');

    $bookingPayload = [
        'packageId' => $package->id,
        'serviceTitle' => $service->title,
        'packageTitle' => $package->title,
        'baseOldSyp' => $package->price !== null ? (float) $package->price : 0,
        'addons' => $addonsPayload,
        'directWhatsappUrl' => $directWaUrl,
    ];
@endphp

<article
    x-data="{ expanded: false }"
    class="relative flex flex-col rounded-2xl bg-card p-6 sm:p-7 transition-colors duration-200 {{ $package->is_featured ? 'border-2 border-accent/80 shadow-xl shadow-accent/5' : 'border border-white/10 hover:border-white/20' }}"
>
    @if($package->is_featured)
        <span class="absolute -top-3.5 start-6 bg-accent text-dark px-3.5 py-1 rounded-full text-xs font-bold tracking-wide">
            {{ __('messages.popular') }}
        </span>
    @endif

    <div class="border-b border-white/10 pb-5 mb-5">
        <p class="text-xs font-medium text-gray-400 mb-1">{{ $service->title }}</p>
        <h3 class="text-xl sm:text-2xl font-bold text-primary">{{ $package->title }}</h3>

        @if($package->note)
            <div class="mt-3 flex items-start gap-2.5 border-s-2 border-accent/70 bg-accent/5 px-3 py-2 rounded-e-lg">
                <p class="text-sm text-gray-300 leading-relaxed">{{ $package->note }}</p>
            </div>
        @endif

        @if($package->price !== null)
            <div class="mt-4">
                <x-price :amount="$package->price" class="text-3xl sm:text-4xl font-bold text-accent" />
            </div>
        @endif
    </div>

    <!-- Key Metadata -->
    @if($package->duration || $package->edited_photos_count || $package->delivery_time)
        <div class="flex flex-wrap gap-2 mb-5">
            @if($package->duration)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface px-3 py-1.5 text-xs text-gray-300 border border-white/5">
                    <svg class="w-3.5 h-3.5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $package->duration }}</span>
                </span>
            @endif
            @if($package->edited_photos_count)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface px-3 py-1.5 text-xs text-gray-300 border border-white/5">
                    <svg class="w-3.5 h-3.5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ $package->edited_photos_count }} {{ __('messages.edited_photos') }}</span>
                </span>
            @endif
            @if($package->delivery_time)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-surface px-3 py-1.5 text-xs text-gray-300 border border-white/5">
                    <svg class="w-3.5 h-3.5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                    <span>{{ $package->delivery_time }}</span>
                </span>
            @endif
        </div>
    @endif

    <!-- Included Features -->
    @if(! empty($visibleFeatures))
        <ul class="space-y-2.5 text-sm text-gray-300 mb-4 flex-grow">
            @foreach($visibleFeatures as $feature)
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-accent shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ $feature }}</span>
                </li>
            @endforeach

            @if(! empty($extraFeatures))
                @foreach($extraFeatures as $feature)
                    <li x-show="expanded" x-cloak class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-accent shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            @endif
        </ul>

        @if(! empty($extraFeatures))
            <button
                type="button"
                @click="expanded = !expanded"
                :aria-expanded="expanded ? 'true' : 'false'"
                class="self-start text-xs font-medium text-accent hover:underline mb-4 min-h-[36px] inline-flex items-center gap-1"
            >
                <span x-show="!expanded">{{ __('messages.show_all_features') }} (+{{ count($extraFeatures) }})</span>
                <span x-show="expanded" x-cloak>{{ __('messages.hide_extra_features') }}</span>
            </button>
        @endif
    @else
        <div class="flex-grow"></div>
    @endif

    <!-- Structured Optional Add-ons Preview -->
    @if($addons->isNotEmpty())
        <div class="mb-5 rounded-xl bg-surface/80 border border-white/5 p-3.5 space-y-2">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">{{ __('messages.optional_addons') }}</p>
            <ul class="space-y-1.5">
                @foreach($addons as $addon)
                    <li class="flex items-center justify-between gap-2 text-xs text-gray-300">
                        <span class="truncate">{{ $addon->name }}</span>
                        <span class="text-accent font-semibold shrink-0">+<x-price :amount="$addon->price" /></span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Primary Smart WhatsApp Booking Button -->
    <button
        type="button"
        @click="$store.booking.openSheet(@js($bookingPayload), $el)"
        class="btn-whatsapp w-full mt-auto"
    >
        <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 2.51 1.411 4.29 1.412 5.51-.001 9.99-4.48 9.993-9.99.002-2.67-1.037-5.18-2.92-7.065C16.03 1.626 13.52 1.002 10.9 1c-5.51.001-9.99 4.48-9.993 9.99-.001 2.015.528 3.99 1.538 5.748l-.997 3.646 3.738-.98z"/>
        </svg>
        <span>{{ __('messages.book_via_whatsapp') }}</span>
    </button>
</article>
