@extends('layouts.app')

@php
    $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
    $portraitMedia = $settings?->getFirstMedia('portrait') ?? $settings?->getFirstMedia('logo');
    $portraitUrl = $portraitMedia
        ? \App\Support\MediaHelper::url($portraitMedia, $portraitMedia->collection_name === 'portrait' ? 'portrait_web' : '')
        : (file_exists(public_path('images/logo.png')) ? asset('images/logo.png') : null);
    $services = \App\Models\Service::where('is_active', true)->orderBy('sort_order')->get();
    $selectedPortfolio = \App\Models\GalleryItem::with('media')->where('is_active', true)->where('is_featured', true)->take(4)->get();
    $cleanWa = preg_replace('/[^0-9]/', '', (string) ($settings?->whatsapp_number ?? ''));
@endphp

@section('title', __('messages.about') . ' - ' . ($settings->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark py-10 md:py-16 min-h-screen">
    <div class="container-editorial space-y-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <!-- Photographer Portrait -->
            <div class="lg:col-span-5">
                <div class="relative rounded-2xl overflow-hidden bg-surface border border-white/10 aspect-[4/5] flex items-center justify-center">
                    @if($portraitUrl)
                        <img src="{{ $portraitUrl }}" alt="{{ $settings->site_name ?? config('app.name') }}" class="w-full h-full object-cover object-top" fetchpriority="high" decoding="async">
                    @else
                        <span class="font-serif text-3xl text-gray-500">{{ $settings->site_name ?? config('app.name') }}</span>
                    @endif
                </div>
            </div>

            <!-- Editorial Introduction -->
            <div class="lg:col-span-7 space-y-6">
                @if($settings?->address)
                    <p class="text-sm font-medium text-accent">{{ $settings->address }}</p>
                @endif

                <h1 class="heading-section font-serif font-bold text-primary">{{ __('messages.about_us') }}</h1>
                <div class="w-16 h-0.5 bg-accent"></div>

                <div class="text-gray-300 text-base sm:text-lg leading-relaxed space-y-4">
                    <p>{{ __('messages.about_p1') }}</p>
                    <p>{{ __('messages.about_p2') }}</p>
                    <p>{{ __('messages.about_p3') }}</p>
                </div>

                @if($services->isNotEmpty())
                    <div class="pt-2">
                        <p class="text-xs uppercase tracking-wider text-gray-500 mb-3">{{ __('messages.our_services') }}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($services as $service)
                                <a href="{{ route('services.show', $service->slug) }}" class="px-4 py-2 rounded-full bg-card border border-white/10 text-sm text-gray-200 hover:border-accent hover:text-accent transition-colors">
                                    {{ $service->title }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-4">
                    @if($cleanWa)
                        <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" class="btn-whatsapp">
                            {{ __('messages.book_via_whatsapp') }}
                        </a>
                    @endif
                    <a href="{{ route('pricing') }}" class="btn-primary">
                        {{ __('messages.packages_and_pricing') }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Selected Portfolio Preview -->
        @if($selectedPortfolio->isNotEmpty())
            <section>
                <div class="flex items-end justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-serif font-bold text-primary">{{ __('messages.featured_gallery') }}</h2>
                        <div class="w-12 h-0.5 bg-accent mt-2"></div>
                    </div>
                    <a href="{{ route('gallery') }}" class="text-sm text-accent hover:underline">{{ __('messages.view_full_gallery') }}</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
                    @foreach($selectedPortfolio as $item)
                        @if($media = $item->getFirstMedia('gallery_items_images'))
                            <a href="{{ \App\Support\MediaHelper::url($media, 'fullscreen') }}" data-fancybox="about-gallery" data-caption="{{ $item->title }}" class="block aspect-[4/5] rounded-xl overflow-hidden bg-surface">
                                <img src="{{ \App\Support\MediaHelper::url($media, 'thumb') }}" alt="{{ $item->title }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                            </a>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
