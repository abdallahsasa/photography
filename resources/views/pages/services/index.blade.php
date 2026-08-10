@extends('layouts.app')

@section('title', __('messages.services') . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark pt-[7em] pb-20">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center mb-16" data-aos="fade-down">
            <h1 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-4">{{ __('messages.our_services') }}</h1>
            <div class="w-24 h-1 bg-accent mx-auto"></div>
        </div>

        @php
            $services = \App\Models\Service::where('is_active', true)->orderBy('sort_order')->get();
            $grouped = $services->groupBy('sort_order');
        @endphp

        @foreach($grouped as $sortOrder => $group)
            @if($group->count() >= 2)
                {{-- Services sharing the same sort_order → side-by-side 2-column row --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    @foreach($group as $service)
                        <div data-aos="fade-up" class="bg-card rounded-xl overflow-hidden shadow-lg hover:shadow-2xl hover:shadow-accent/5 transition-all duration-300 group border border-white/5">
                            <div class="relative h-72 w-full" x-data="{ swiper: null }" x-init="swiper = new Swiper($refs.miniSlider, { modules: [SwiperModules.Navigation, SwiperModules.Pagination, SwiperModules.Autoplay], autoplay: { delay: 2500 + (Math.random() * 2000), disableOnInteraction: false }, speed: 1000, pagination: { el: '.swiper-pagination', clickable: true } })">
                                <div class="swiper h-full w-full" x-ref="miniSlider">
                                    <div class="swiper-wrapper">
                                        @forelse($service->getMedia('services_gallery') as $media)
                                            <div class="swiper-slide">
                                                <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $service->title }}">
                                            </div>
                                        @empty
                                            <div class="swiper-slide bg-surface flex items-center justify-center">
                                                <span class="text-gray-600">No images</span>
                                            </div>
                                        @endforelse
                                    </div>
                                    <div class="swiper-pagination"></div>
                                </div>
                            </div>
                            
                            <div class="p-8">
                                <h2 class="text-2xl font-bold text-primary mb-2">{{ $service->title }}</h2>
                                @if($service->note)
                                    <div class="mb-5 w-full bg-red-600 text-white p-4 rounded-xl shadow-[0_0_20px_rgba(220,38,38,0.5)] flex items-center justify-center gap-3 border-2 border-red-400">
                                        <svg class="w-6 h-6 flex-shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        <p class="text-lg font-black uppercase tracking-widest leading-tight">{{ $service->note }}</p>
                                    </div>
                                @endif
                                <p class="text-gray-500 mb-6 line-clamp-3">{{ $service->short_description }}</p>
                                <div class="flex items-center justify-between border-t border-white/5 pt-6">
                                    @if($service->starting_price)
                                        <div class="flex flex-col">
                                            <span class="text-xs text-gray-600 uppercase tracking-wider">{{ __('messages.starting_from') }}</span>
                                            <span class="text-xl text-accent font-bold">{{ number_format($service->starting_price) }} {{ __('messages.currency') }}</span>
                                        </div>
                                    @else
                                        <span></span>
                                    @endif
                                    <a href="{{ route('services.show', $service->slug) }}" class="bg-accent text-dark px-6 py-2 rounded-full hover:bg-primary transition-colors duration-300 text-sm font-medium">
                                        {{ __('messages.view_details') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Single services → collect into 3-column grid --}}
                @if($loop->first || $grouped->keys()[$loop->index - 1] === null || $grouped->get($grouped->keys()[$loop->index - 1])->count() >= 2)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                @endif
                @foreach($group as $service)
                    <div data-aos="fade-up" class="bg-card rounded-xl overflow-hidden shadow-lg hover:shadow-2xl hover:shadow-accent/5 transition-all duration-300 group border border-white/5">
                        <div class="relative h-72 w-full" x-data="{ swiper: null }" x-init="swiper = new Swiper($refs.miniSlider, { modules: [SwiperModules.Navigation, SwiperModules.Pagination, SwiperModules.Autoplay], autoplay: { delay: 2500 + (Math.random() * 2000), disableOnInteraction: false }, speed: 1000, pagination: { el: '.swiper-pagination', clickable: true } })">
                            <div class="swiper h-full w-full" x-ref="miniSlider">
                                <div class="swiper-wrapper">
                                    @forelse($service->getMedia('services_gallery') as $media)
                                        <div class="swiper-slide">
                                            <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="{{ $service->title }}">
                                        </div>
                                    @empty
                                        <div class="swiper-slide bg-surface flex items-center justify-center">
                                            <span class="text-gray-600">No images</span>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-primary mb-2">{{ $service->title }}</h2>
                            @if($service->note)
                                <div class="mb-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-accent/10 border border-accent/20">
                                    <svg class="w-3.5 h-3.5 text-accent flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <span class="text-xs font-semibold text-accent tracking-wide">{{ $service->note }}</span>
                                </div>
                            @endif
                            <p class="text-gray-500 mb-6 line-clamp-3">{{ $service->short_description }}</p>
                            <div class="flex items-center justify-between border-t border-white/5 pt-6">
                                @if($service->starting_price)
                                    <div class="flex flex-col">
                                        <span class="text-xs text-gray-600 uppercase tracking-wider">{{ __('messages.starting_from') }}</span>
                                        <span class="text-xl text-accent font-bold">{{ number_format($service->starting_price) }} {{ __('messages.currency') }}</span>
                                    </div>
                                @else
                                    <span></span>
                                @endif
                                <a href="{{ route('services.show', $service->slug) }}" class="bg-accent text-dark px-6 py-2 rounded-full hover:bg-primary transition-colors duration-300 text-sm font-medium">
                                    {{ __('messages.view_details') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
                @php
                    $nextIndex = $loop->index + 1;
                    $keys = $grouped->keys()->toArray();
                    $isLastSingle = !isset($keys[$nextIndex]) || $grouped->get($keys[$nextIndex])->count() >= 2;
                @endphp
                @if($isLastSingle)
                    </div>
                @endif
            @endif
        @endforeach
    </div>
</div>
@endsection
