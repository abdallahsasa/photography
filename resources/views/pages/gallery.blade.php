@extends('layouts.app')

@php
    $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
    $bookingService = app(\App\Services\BookingInquiryService::class);

    $galleryItems = \App\Models\GalleryItem::with(['media', 'service'])
        ->where('is_active', true)
        ->latest()
        ->get()
        ->filter(fn ($item) => $item->getFirstMedia('gallery_items_images') !== null)
        ->values();

    $activeServiceIds = $galleryItems->pluck('service_id')->filter()->unique()->all();
    $categories = \App\Models\Service::where('is_active', true)
        ->whereIn('id', $activeServiceIds)
        ->orderBy('sort_order')
        ->get();

    $itemsPayload = $galleryItems->map(function ($item) use ($bookingService) {
        $media = $item->getFirstMedia('gallery_items_images');
        return [
            'id' => $item->id,
            'serviceId' => $item->service_id ? (string) $item->service_id : 'none',
            'serviceTitle' => $item->service?->title ?? '',
            'title' => $item->title,
            'location' => $item->location ?? '',
            'thumb' => \App\Support\MediaHelper::url($media, 'thumb'),
            'full' => \App\Support\MediaHelper::url($media, 'fullscreen'),
            'bookUrl' => $bookingService->buildSimilarSessionUrl($item->service, $item->title),
        ];
    })->values()->all();
@endphp

@section('title', __('messages.gallery') . ' - ' . ($settings->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark py-10 md:py-16 min-h-screen">
    <div class="container-editorial">
        <div class="text-center max-w-2xl mx-auto mb-8 md:mb-12">
            <h1 class="heading-section font-serif font-bold text-primary mb-3">{{ __('messages.our_portfolio') }}</h1>
            <div class="w-16 h-0.5 bg-accent mx-auto mb-4"></div>
            <p class="text-gray-400">{{ __('messages.portfolio_description') }}</p>
        </div>

        <div
            x-data="{
                filter: 'all',
                limit: 12,
                items: @js($itemsPayload),
                get filtered() {
                    return this.filter === 'all'
                        ? this.items
                        : this.items.filter(i => i.serviceId === this.filter);
                },
                get visibleItems() {
                    return this.filtered.slice(0, this.limit);
                },
                setFilter(val) {
                    this.filter = val;
                    this.limit = 12;
                },
                loadMore() {
                    this.limit += 12;
                },
                openLightbox(index) {
                    const slides = this.filtered.map(item => ({
                        src: item.full,
                        caption: item.title + (item.serviceTitle ? ' — ' + item.serviceTitle : ''),
                    }));
                    if (window.Fancybox && slides.length) {
                        window.Fancybox.show(slides, {
                            startIndex: index,
                            Toolbar: {
                                display: {
                                    left: ['infobar'],
                                    middle: ['zoomIn', 'zoomOut', 'toggle1to1'],
                                    right: ['thumbs', 'close'],
                                },
                            },
                            on: {
                                init: () => $store.ui && $store.ui.pushOverlay(),
                                destroy: () => $store.ui && $store.ui.popOverlay(),
                            },
                        });
                    }
                }
            }"
        >
            <!-- Horizontally Scrollable Filter Chips (Mobile-First & RTL-Aware) -->
            <div class="flex items-center md:justify-center gap-2.5 overflow-x-auto no-scrollbar pb-3 mb-8 -mx-4 px-4 sm:mx-0 sm:px-0" role="tablist" aria-label="{{ __('messages.our_portfolio') }}">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="filter === 'all' ? 'true' : 'false'"
                    @click="setFilter('all')"
                    :class="filter === 'all' ? 'bg-accent text-dark border-accent font-semibold' : 'bg-card text-gray-300 border-white/10 hover:border-accent/50 hover:text-accent'"
                    class="min-h-[44px] px-5 py-2 rounded-full border text-sm whitespace-nowrap shrink-0 transition-colors"
                >
                    {{ __('messages.all') }}
                </button>
                @foreach($categories as $category)
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="filter === '{{ $category->id }}' ? 'true' : 'false'"
                        @click="setFilter('{{ $category->id }}')"
                        :class="filter === '{{ $category->id }}' ? 'bg-accent text-dark border-accent font-semibold' : 'bg-card text-gray-300 border-white/10 hover:border-accent/50 hover:text-accent'"
                        class="min-h-[44px] px-5 py-2 rounded-full border text-sm whitespace-nowrap shrink-0 transition-colors"
                    >
                        {{ $category->title }}
                    </button>
                @endforeach
            </div>

            <!-- Masonry Portfolio Grid -->
            <template x-if="visibleItems.length > 0">
                <div class="masonry-grid">
                    <template x-for="(item, idx) in visibleItems" :key="item.id">
                        <figure class="masonry-item relative group overflow-hidden rounded-xl bg-surface border border-white/5">
                            <button
                                type="button"
                                @click="openLightbox(idx)"
                                class="block w-full text-start focus:outline-none"
                                :aria-label="item.title"
                            >
                                <img
                                    :src="item.thumb"
                                    :alt="item.title"
                                    class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </button>
                            <figcaption class="p-3 bg-card/95 border-t border-white/5 space-y-1.5">
                                <p class="text-xs sm:text-sm font-semibold text-primary leading-snug line-clamp-1" x-text="item.title"></p>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] text-gray-400 truncate" x-text="item.serviceTitle || item.location"></span>
                                    <a
                                        :href="item.bookUrl"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-[11px] font-medium text-accent hover:underline whitespace-nowrap shrink-0"
                                    >
                                        {{ __('messages.book_similar_session') }}
                                    </a>
                                </div>
                            </figcaption>
                        </figure>
                    </template>
                </div>
            </template>

            <!-- Empty State -->
            <template x-if="visibleItems.length === 0">
                <p class="text-center text-gray-400 py-16">{{ __('messages.no_photos_in_category') }}</p>
            </template>

            <!-- Load More Button -->
            <div x-show="filtered.length > visibleItems.length" x-cloak class="text-center mt-10">
                <button type="button" @click="loadMore()" class="btn-secondary">
                    {{ __('messages.load_more') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
