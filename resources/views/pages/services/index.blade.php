@extends('layouts.app')

@section('title', __('messages.services') . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))

@section('content')
<div class="bg-gray-50 pt-[7em] pb-20">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center mb-16">
            <h1 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-4">{{ __('messages.our_services') }}</h1>
            <div class="w-24 h-1 bg-accent mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach(\App\Models\Service::where('is_active', true)->orderBy('sort_order')->get() as $service)
                <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-shadow duration-300 group">
                    <div class="relative h-72 w-full" x-data="{ swiper: null }" x-init="swiper = new Swiper($refs.miniSlider, { modules: [SwiperModules.Navigation, SwiperModules.Pagination], pagination: { el: '.swiper-pagination', clickable: true } })">
                        <div class="swiper h-full w-full" x-ref="miniSlider">
                            <div class="swiper-wrapper">
                                @forelse($service->getMedia('services_gallery') as $media)
                                    <div class="swiper-slide">
                                        <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $service->title }}">
                                    </div>
                                @empty
                                    <div class="swiper-slide bg-gray-200 flex items-center justify-center">
                                        <span class="text-gray-400">No images</span>
                                    </div>
                                @endforelse
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <h2 class="text-2xl font-bold text-primary mb-3">{{ $service->title }}</h2>
                        <p class="text-gray-600 mb-6 line-clamp-3">{{ $service->short_description }}</p>
                        <div class="flex items-center justify-between border-t border-gray-100 pt-6">
                            @if($service->starting_price)
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-500 uppercase tracking-wider">{{ __('messages.starting_from') }}</span>
                                    <span class="text-xl text-accent font-bold">{{ number_format($service->starting_price) }} {{ __('messages.currency') }}</span>
                                </div>
                            @else
                                <span></span>
                            @endif
                            <a href="{{ route('services.show', $service->slug) }}" class="bg-primary text-white px-6 py-2 rounded-full hover:bg-accent transition-colors duration-300 text-sm font-medium">
                                {{ __('messages.view_details') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
