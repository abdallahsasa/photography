@extends('layouts.app')

@php
    $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
    $hero = \App\Models\HeroSlider::with('media')->where('is_active', true)->orderBy('sort_order')->first();
    $featuredGallery = \App\Models\GalleryItem::with(['media', 'service'])->where('is_featured', true)->where('is_active', true)->whereHas('media', fn ($q) => $q->where('collection_name', 'gallery_items_images'))->latest()->take(10)->get();
    $services = \App\Models\Service::with(['media', 'packages'])->where('is_active', true)->orderBy('sort_order')->take(4)->get();
    $services->filter(fn ($service) => !$service->hasMedia('services_gallery'))
        ->load(['galleryItems' => fn ($query) => $query->where('is_active', true)
            ->whereHas('media', fn ($media) => $media->where('collection_name', 'gallery_items_images'))
            ->with('media')->latest()->limit(1)]);
    $testimonials = \App\Models\Testimonial::with(['media', 'service'])->where('is_active', true)->get();
    $cleanWa = preg_replace('/[^0-9]/', '', (string) $settings?->whatsapp_number);
    $desktop = $hero?->getFirstMedia('hero_images');
    $mobile = $hero?->getFirstMedia('hero_images_mobile') ?? $desktop;
    $portrait = $settings?->getFirstMedia('portrait');
    $banner = $featuredGallery->last()?->getFirstMedia('gallery_items_images') ?? $desktop;
@endphp

@section('title', __('messages.home') . ' - ' . ($settings->site_name ?? config('app.name')))
@section('content')
<section class="relative isolate flex min-h-[65svh] items-end justify-center bg-surface text-center px-5 pb-10 pt-20">
    @if($mobile)
        <picture>
            <source media="(max-width: 767px)" srcset="{{ \App\Support\MediaHelper::url($mobile, 'hero_mobile') }}">
            <img src="{{ \App\Support\MediaHelper::url($desktop ?? $mobile, 'hero_desktop') }}" fetchpriority="high"
                 class="absolute inset-0 -z-20 size-full object-cover {{ $hero->focalPointClass() }}" alt="">
        </picture>
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>
    <x-christmas-effect />
    <div class="max-w-2xl">
        @if($settings?->address)
            <p class="flex items-center justify-center gap-3 text-sm font-medium text-amber-100 mb-3">
                <span class="w-8 h-px bg-accent" aria-hidden="true"></span>
                {{ $settings->address }}
                <span class="w-8 h-px bg-accent" aria-hidden="true"></span>
            </p>
        @endif
        <h1 class="heading-hero font-serif font-semibold text-white text-balance drop-shadow-lg">{{ $hero?->title ?: ($settings->site_name ?? config('app.name')) }}</h1>
        @if($hero?->subtitle)
            <p class="mt-3 mx-auto max-w-md text-balance leading-relaxed text-white/95 drop-shadow-md">{{ $hero->subtitle }}</p>
        @endif
        <div class="mt-6 flex flex-wrap items-center justify-center gap-x-5 gap-y-2">
            <a href="{{ route('gallery') }}" class="btn-primary">{{ __('messages.explore_my_work') }}</a>
            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 min-h-[48px] font-medium text-white hover:text-accent">
                {{ __('messages.our_services') }}
                <span aria-hidden="true" class="rtl:rotate-180 text-accent text-xl">→</span>
            </a>
        </div>
    </div>
</section>

@if($featuredGallery->isNotEmpty())
<section class="section-spacing overflow-hidden" aria-labelledby="selected-work">
    <div class="container-editorial flex items-center justify-between gap-3 mb-5">
        <h2 id="selected-work" class="heading-section font-serif text-primary">{{ __('messages.selected_work') }}</h2>
        <a class="text-accent text-sm py-3" href="{{ route('gallery') }}">{{ __('messages.see_all') }}</a>
    </div>
    <div class="swiper portfolio-strip" x-data="{ current: 0 }"
         x-init="new Swiper($el, {
            modules: [SwiperModules.Navigation], slidesPerView: 'auto', centeredSlides: true,
            initialSlide: {{ $featuredGallery->count() >= 3 ? 1 : 0 }}, spaceBetween: 12, rewind: true, speed: matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 420,
            navigation: { prevEl: $refs.previous, nextEl: $refs.next },
            on: { slideChange: slider => current = slider.activeIndex }
         })">
        <div class="swiper-wrapper">
            @foreach($featuredGallery as $item)
                @php $media = $item->getFirstMedia('gallery_items_images'); @endphp
                <figure class="swiper-slide text-center">
                    <a href="{{ \App\Support\MediaHelper::url($media, 'fullscreen') }}" data-fancybox="featured-gallery"
                       data-caption="{{ $item->title }}" class="block aspect-[4/5] overflow-hidden rounded-xl">
                        <img src="{{ \App\Support\MediaHelper::url($media, 'preview') }}" alt="{{ $item->title ?: $item->service?->title }}"
                             class="size-full object-cover" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async">
                    </a>
                    <figcaption class="text-primary pt-3 text-sm">{{ $item->service?->title ?: $item->title }}</figcaption>
                </figure>
            @endforeach
        </div>
        @if($featuredGallery->count() > 1)
            <div class="flex items-center justify-center gap-3 mt-1">
                <button type="button" x-ref="previous" aria-label="{{ __('messages.prev_photo') }}" class="size-12 text-accent text-xl rtl:rotate-180">←</button>
                <div class="w-28 h-0.5 bg-white/20"><div class="h-full bg-accent motion-safe:transition-all" :style="{ width: (current + 1) * 100 / {{ $featuredGallery->count() }} + '%' }"></div></div>
                <button type="button" x-ref="next" aria-label="{{ __('messages.next_photo') }}" class="size-12 text-accent text-xl rtl:rotate-180">→</button>
            </div>
        @endif
    </div>
</section>
@endif

@if($services->isNotEmpty())
<section class="section-spacing bg-surface">
    <div class="container-editorial">
        <div class="flex items-center justify-between gap-3 mb-5">
            <h2 class="heading-section font-serif text-primary">{{ __('messages.our_services') }}</h2>
            <a href="{{ route('services.index') }}" class="text-accent text-sm py-3">{{ __('messages.see_all') }}</a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-3 gap-y-6">
            @foreach($services as $service)
                <a href="{{ route('services.show', $service->slug) }}" class="min-w-0 group">
                    @php
                        $cover = $service->getFirstMedia('services_gallery')
                            ?? $service->galleryItems->first()?->getFirstMedia('gallery_items_images');
                    @endphp
                    @if($cover)
                        <img src="{{ \App\Support\MediaHelper::url($cover, $cover->collection_name === 'services_gallery' ? 'card' : 'thumb') }}" class="aspect-[4/5] rounded-xl object-cover w-full mb-3" loading="lazy" alt="">
                    @else
                        <div class="aspect-[4/5] mb-3 grid place-items-center rounded-xl bg-dark" aria-hidden="true">
                            <img src="{{ asset('images/logo.png') }}" alt="" class="w-2/3">
                        </div>
                    @endif
                    <h3 class="font-semibold text-primary group-hover:text-accent">{{ $service->title }}</h3>
                    @php $price = $service->effectiveStartingPrice(); @endphp
                    @if($price !== null)
                        <span class="text-sm text-gray-300">{{ __('messages.starting_from') }} <x-price :amount="$price" class="text-accent" /></span>
                    @endif
                </a>
            @endforeach
        </div>
        <div class="text-center mt-8"><a href="{{ route('pricing') }}" class="btn-secondary">{{ __('messages.view_all_packages') }}</a></div>
    </div>
</section>
@endif

<section class="section-spacing container-editorial max-w-2xl text-center">
    @if($portrait)
        <img class="mx-auto mb-6 w-44 aspect-[4/5] object-cover object-top rounded-xl" loading="lazy" src="{{ \App\Support\MediaHelper::url($portrait, 'portrait_web') }}" alt="{{ $settings->site_name }}">
    @endif
    <h2 class="heading-section font-serif text-primary mb-4">{{ __('messages.behind_lens_home') }}</h2>
    <p class="text-gray-300 leading-relaxed mb-4">{{ __('messages.about_p1') }}</p>
    <a href="{{ route('about') }}" class="text-accent inline-block py-3">{{ __('messages.view_details') }}</a>
</section>

    <!-- 6. Client Testimonials -->
    @if($testimonials->isNotEmpty())
        <section class="section-spacing bg-surface">
            <div class="container-editorial">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <h2 class="heading-section font-serif font-bold text-primary">{{ __('messages.client_testimonials') }}</h2>
                    <div class="w-16 h-0.5 bg-accent mx-auto mt-3"></div>
                </div>

                <div
                    class="relative max-w-3xl mx-auto"
                    x-data="{ swiper: null }"
                    x-init="swiper = new Swiper($refs.testimonialSlider, { modules: [SwiperModules.Navigation, SwiperModules.Pagination], autoHeight: true, pagination: { el: '.swiper-pagination', clickable: true } })"
                >
                    <div class="swiper !pb-10" x-ref="testimonialSlider">
                        <div class="swiper-wrapper">
                            @foreach($testimonials as $testimonial)
                                <div class="swiper-slide text-center px-2 sm:px-8">
                                    <div class="text-accent mb-4 flex justify-center gap-1" aria-label="{{ $testimonial->rating }} / 5">
                                        @for($i = 0; $i < $testimonial->rating; $i++)
                                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                        @endfor
                                    </div>
                                    <blockquote class="text-lg sm:text-xl text-gray-200 mb-6 leading-relaxed">"{{ $testimonial->text }}"</blockquote>
                                    <div class="flex items-center justify-center gap-3">
                                        @if($avatarMedia = $testimonial->getFirstMedia('testimonials_photos'))
                                            <img src="{{ \App\Support\MediaHelper::url($avatarMedia, 'avatar') }}" alt="{{ $testimonial->client_name }}" width="48" height="48" loading="lazy" class="w-12 h-12 rounded-full object-cover border border-accent/60">
                                        @endif
                                        <div class="text-start">
                                            <p class="font-bold text-primary">{{ $testimonial->client_name }}</p>
                                            @if($testimonial->service)
                                                <p class="text-xs text-accent">{{ $testimonial->service->title }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </section>
    @endif


<section class="relative isolate text-center py-20 px-5">
    @if($banner)
        <img src="{{ \App\Support\MediaHelper::url($banner, 'preview') }}" class="absolute inset-0 -z-10 size-full object-cover opacity-30" alt="" loading="lazy">
    @endif
    <h2 class="heading-section font-serif text-white mb-6">{{ __('messages.ready_to_book') }}</h2>
    <a class="btn-primary" href="{{ $cleanWa ? 'https://wa.me/'.$cleanWa : route('contact') }}">
        {{ __($cleanWa ? 'messages.book_via_whatsapp' : 'messages.contact_us') }}
    </a>
</section>
@endsection
