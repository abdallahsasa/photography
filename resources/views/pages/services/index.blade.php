@extends('layouts.app')

@php
    $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
    $services = \App\Models\Service::with(['media', 'packages'])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();
@endphp

@section('title', __('messages.services') . ' - ' . ($settings->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark py-10 md:py-16 min-h-screen">
    <div class="container-editorial">
        <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14">
            <h1 class="heading-section font-serif font-bold text-primary mb-3">{{ __('messages.our_services') }}</h1>
            <div class="w-16 h-0.5 bg-accent mx-auto mb-4"></div>
            <p class="text-gray-400">{{ __('messages.pricing_description') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
                @php
                    $coverMedia = $service->getFirstMedia('services_gallery');
                    $coverUrl = \App\Support\MediaHelper::url($coverMedia, 'card');
                    $effectiveStart = $service->effectiveStartingPrice();
                @endphp
                <article class="flex flex-col bg-card rounded-2xl overflow-hidden border border-white/5 hover:border-accent/30 transition-colors">
                    <a href="{{ route('services.show', $service->slug) }}" class="block relative aspect-[4/3] bg-surface overflow-hidden">
                        @if($coverUrl)
                            <img src="{{ $coverUrl }}" alt="{{ $service->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-[1.03]" loading="lazy" decoding="async">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-600 text-sm">{{ $service->title }}</div>
                        @endif
                    </a>

                    <div class="p-6 flex-1 flex flex-col">
                        <h2 class="text-xl sm:text-2xl font-bold text-primary mb-2">{{ $service->title }}</h2>

                        @if($service->note)
                            <div class="mb-4 border-s-2 border-accent/70 bg-accent/5 px-3 py-2 rounded-e-lg">
                                <p class="text-sm text-gray-300 leading-relaxed">{{ $service->note }}</p>
                            </div>
                        @endif

                        @if($service->short_description)
                            <p class="text-sm text-gray-400 line-clamp-3 mb-5 flex-grow">{{ $service->short_description }}</p>
                        @endif

                        <div class="border-t border-white/5 pt-4 mt-auto space-y-3">
                            <div class="flex items-center justify-between gap-3">
                                @if($effectiveStart !== null)
                                    <div class="flex flex-col">
                                        <span class="text-xs text-gray-500">{{ __('messages.starting_from') }}</span>
                                        <x-price :amount="$effectiveStart" class="text-lg font-bold text-accent" />
                                    </div>
                                @else
                                    <span></span>
                                @endif
                                <a href="{{ route('services.show', $service->slug) }}" class="btn-primary !min-h-[44px] !px-5 !py-2 !text-sm">
                                    {{ __('messages.view_details') }}
                                </a>
                            </div>

                            @if($service->packages->isNotEmpty())
                                <a href="{{ route('pricing', ['service' => $service->id]) }}" class="block text-center text-xs text-gray-400 hover:text-accent transition-colors py-1">
                                    {{ __('messages.view_service_pricing') }} →
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</div>
@endsection
