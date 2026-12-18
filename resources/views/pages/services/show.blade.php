@extends('layouts.app')

@php
    $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
    $service->loadMissing(['media', 'packages.activeAddons', 'faqs', 'galleryItems.media']);
    $effectiveStart = $service->effectiveStartingPrice();
    $whatsapp = $settings?->whatsapp_number;
    $heroMedia = $service->getFirstMedia('services_gallery');
    $galleryMedia = $service->getMedia('services_gallery');
    $relatedPortfolio = $service->galleryItems->where('is_active', true)->take(6);
@endphp

@section('title', $service->seo_title ?? ($service->title . ' - ' . ($settings->site_name ?? config('app.name'))))
@section('meta_description', $service->seo_description ?? $service->short_description ?? '')
@if($heroMedia)
    @section('meta_image', \App\Support\MediaHelper::url($heroMedia, 'card'))
@endif

@section('content')
<div class="bg-dark min-h-screen">
    <!-- 1. Service Header -->
    <section class="relative bg-surface py-12 md:py-20 overflow-hidden border-b border-white/5">
        @if($heroMedia)
            <img src="{{ \App\Support\MediaHelper::url($heroMedia, 'fullscreen') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-20 blur-sm" fetchpriority="high" decoding="async">
        @endif
        <div class="absolute inset-0 bg-gradient-to-b from-dark/70 via-dark/60 to-dark"></div>

        <div class="container-editorial relative z-10 text-center max-w-3xl">
            <h1 class="heading-hero font-serif font-bold text-primary mb-4">{{ $service->title }}</h1>

            @if($service->short_description)
                <p class="text-base sm:text-lg text-gray-300 leading-relaxed mb-6">{{ $service->short_description }}</p>
            @endif

            @if($service->note)
                <div class="inline-flex items-start gap-2.5 border-s-2 border-accent bg-accent/10 px-4 py-3 rounded-e-xl text-start mb-6 max-w-xl">
                    <p class="text-sm sm:text-base text-gray-200 leading-relaxed">{{ $service->note }}</p>
                </div>
            @endif

            @if($effectiveStart !== null)
                <div class="mb-6">
                    <span class="block text-xs uppercase tracking-wider text-gray-400 mb-1">{{ __('messages.starting_from') }}</span>
                    <x-price :amount="$effectiveStart" class="text-2xl sm:text-3xl font-bold text-accent justify-center" />
                </div>
            @endif

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3">
                @if($service->packages->isNotEmpty())
                    <a href="#pricing-section" class="btn-primary">{{ __('messages.pricing_packages') }}</a>
                @endif
                <a href="{{ route('pricing', ['service' => $service->id]) }}" class="btn-secondary">{{ __('messages.packages_and_pricing') }}</a>
            </div>
        </div>
    </section>

    <div class="container-editorial section-spacing space-y-16">
        <!-- 2. Selected Service Photographs -->
        @if($galleryMedia->isNotEmpty())
            <section>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                    @foreach($galleryMedia as $media)
                        <a
                            href="{{ \App\Support\MediaHelper::url($media, 'fullscreen') }}"
                            data-fancybox="service-gallery"
                            data-caption="{{ $service->title }}"
                            class="block aspect-square overflow-hidden rounded-xl bg-surface group"
                        >
                            <img
                                src="{{ \App\Support\MediaHelper::url($media, 'card') }}"
                                alt="{{ $service->title }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                loading="lazy"
                                decoding="async"
                            >
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 3. Description -->
        @if($service->description)
            <section class="max-w-4xl mx-auto bg-card p-6 sm:p-10 rounded-2xl border border-white/5">
                <h2 class="text-2xl font-bold text-primary mb-4">{{ __('messages.description') }}</h2>
                <div class="text-gray-300 leading-relaxed space-y-3">
                    {!! nl2br(e($service->description)) !!}
                </div>
            </section>
        @endif

        <!-- 4. Available Packages & Optional Add-ons -->
        @if($service->packages->isNotEmpty())
            <section id="pricing-section" class="scroll-mt-24">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <h2 class="heading-section font-serif font-bold text-primary mb-3">{{ __('messages.pricing_packages') }}</h2>
                    <div class="w-16 h-0.5 bg-accent mx-auto mb-4"></div>
                    <p class="text-gray-400">{{ __('messages.choose_package') }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 {{ $service->packages->count() === 1 ? 'lg:grid-cols-1 max-w-md mx-auto' : ($service->packages->count() === 2 ? 'lg:grid-cols-2 max-w-4xl mx-auto' : 'lg:grid-cols-3') }} gap-6">
                    @foreach($service->packages as $package)
                        <x-package-card :package="$package" :service="$service" :whatsapp-number="$whatsapp" />
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 5. Relevant Portfolio Examples -->
        @if($relatedPortfolio->isNotEmpty())
            <section>
                <div class="flex items-end justify-between gap-4 mb-8">
                    <div>
                        <h2 class="heading-section font-serif font-bold text-primary">{{ __('messages.featured_gallery') }}</h2>
                        <div class="w-16 h-0.5 bg-accent mt-3"></div>
                    </div>
                    <a href="{{ route('gallery') }}" class="text-sm text-accent hover:underline">{{ __('messages.view_full_gallery') }}</a>
                </div>
                <div class="masonry-grid">
                    @foreach($relatedPortfolio as $item)
                        @if($media = $item->getFirstMedia('gallery_items_images'))
                            <figure class="masonry-item overflow-hidden rounded-xl bg-surface">
                                <a href="{{ \App\Support\MediaHelper::url($media, 'fullscreen') }}" data-fancybox="related-portfolio" data-caption="{{ $item->title }}" class="block">
                                    <img src="{{ \App\Support\MediaHelper::url($media, 'thumb') }}" alt="{{ $item->title }}" class="w-full h-auto object-cover" loading="lazy" decoding="async">
                                </a>
                            </figure>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        <!-- 6. Related FAQs -->
        @if($service->faqs->isNotEmpty())
            <section class="max-w-3xl mx-auto" x-data="{ active: null }">
                <div class="text-center mb-8">
                    <h2 class="heading-section font-serif font-bold text-primary">{{ __('messages.faqs') }}</h2>
                    <div class="w-16 h-0.5 bg-accent mx-auto mt-3"></div>
                </div>
                <div class="space-y-3">
                    @foreach($service->faqs as $index => $faq)
                        <div class="bg-card rounded-2xl border border-white/5 overflow-hidden">
                            <button
                                type="button"
                                @click="active = active === {{ $index }} ? null : {{ $index }}"
                                :aria-expanded="active === {{ $index }} ? 'true' : 'false'"
                                class="w-full min-h-[56px] text-start px-5 py-4 font-semibold text-primary hover:text-accent flex justify-between items-center gap-4 transition-colors"
                            >
                                <span>{{ $faq->question }}</span>
                                <svg class="w-5 h-5 text-accent shrink-0 transition-transform duration-200" :class="active === {{ $index }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="active === {{ $index }}" x-cloak class="px-5 pb-5 pt-3 text-sm text-gray-400 leading-relaxed border-t border-white/5">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
