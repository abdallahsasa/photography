@extends('layouts.app')

@php
    $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
    $servicesWithPackages = \App\Models\Service::with(['packages.activeAddons'])
        ->whereHas('packages')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get();

    $requestedServiceId = request()->query('service');
    $validIds = $servicesWithPackages->pluck('id')->map(fn ($id) => (string) $id)->all();
    $initialService = ($requestedServiceId && in_array((string) $requestedServiceId, $validIds, true))
        ? (string) $requestedServiceId
        : 'all';

    $whatsapp = $settings?->whatsapp_number;
@endphp

@section('title', __('messages.pricing') . ' - ' . ($settings->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark py-10 md:py-16 min-h-screen">
    <div class="container-editorial" x-data="{ activeService: @js($initialService) }">
        <!-- Pricing Header + Prominent Currency Selector -->
        <div class="text-center max-w-2xl mx-auto mb-8 md:mb-10">
            <h1 class="heading-section font-serif font-bold text-primary mb-3">{{ __('messages.investment') }}</h1>
            <div class="w-16 h-0.5 bg-accent mx-auto mb-4"></div>
            <p class="text-gray-400 mb-6">{{ __('messages.pricing_description') }}</p>

            <div class="inline-flex items-center justify-center">
                <x-currency-switcher />
            </div>
        </div>

        <!-- Horizontally Scrollable Service Category Filter Chips -->
        @if($servicesWithPackages->count() > 1)
            <div class="flex items-center md:justify-center gap-2.5 overflow-x-auto no-scrollbar pb-3 mb-10 -mx-4 px-4 sm:mx-0 sm:px-0" role="tablist" aria-label="{{ __('messages.our_services') }}">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="activeService === 'all' ? 'true' : 'false'"
                    @click="activeService = 'all'"
                    :class="activeService === 'all' ? 'bg-accent text-dark border-accent font-semibold' : 'bg-card text-gray-300 border-white/10 hover:border-accent/50 hover:text-accent'"
                    class="min-h-[44px] px-5 py-2 rounded-full border text-sm whitespace-nowrap shrink-0 transition-colors"
                >
                    {{ __('messages.all') }}
                </button>
                @foreach($servicesWithPackages as $service)
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="activeService === '{{ $service->id }}' ? 'true' : 'false'"
                        @click="activeService = '{{ $service->id }}'"
                        :class="activeService === '{{ $service->id }}' ? 'bg-accent text-dark border-accent font-semibold' : 'bg-card text-gray-300 border-white/10 hover:border-accent/50 hover:text-accent'"
                        class="min-h-[44px] px-5 py-2 rounded-full border text-sm whitespace-nowrap shrink-0 transition-colors"
                    >
                        {{ $service->title }}
                    </button>
                @endforeach
            </div>
        @endif

        <!-- Service Package Sections -->
        <div class="space-y-14">
            @foreach($servicesWithPackages as $service)
                <section
                    x-show="activeService === 'all' || activeService === '{{ $service->id }}'"
                    x-transition
                    class="space-y-6"
                >
                    <div class="text-center max-w-2xl mx-auto">
                        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-primary">{{ $service->title }}</h2>
                        @if($service->note)
                            <div class="mt-3 inline-flex items-start gap-2.5 border-s-2 border-accent bg-accent/10 px-4 py-2.5 rounded-e-xl text-start">
                                <p class="text-sm text-gray-200 leading-relaxed">{{ $service->note }}</p>
                            </div>
                        @endif
                    </div>

                    @php $pkgCount = $service->packages->count(); @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 {{ $pkgCount === 1 ? 'lg:grid-cols-1 max-w-md mx-auto' : ($pkgCount === 2 ? 'lg:grid-cols-2 max-w-4xl mx-auto' : 'lg:grid-cols-3') }} gap-6">
                        @foreach($service->packages as $package)
                            <x-package-card :package="$package" :service="$service" :whatsapp-number="$whatsapp" />
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>

        <!-- Custom Quote CTA -->
        <div class="mt-16 bg-surface border border-white/5 rounded-3xl p-8 md:p-12 text-center max-w-3xl mx-auto">
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-primary mb-3">{{ __('messages.custom_quote_title') }}</h2>
            <p class="text-gray-400 mb-6 max-w-xl mx-auto">{{ __('messages.custom_quote_desc') }}</p>
            <a href="{{ route('contact') }}" class="btn-primary">
                {{ __('messages.request_custom_quote') }}
            </a>
        </div>
    </div>
</div>
@include('pages.partials.faq')
@endsection
