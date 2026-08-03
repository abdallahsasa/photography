@extends('layouts.app')

@section('title', __('messages.gallery') . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark pt-[7em] pb-20 min-h-screen">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center mb-12" data-aos="fade-down">
            <h1 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-4">{{ __('messages.our_portfolio') }}</h1>
            <div class="w-24 h-1 bg-accent mx-auto mb-8"></div>
            <p class="text-gray-500 max-w-2xl mx-auto">{{ __('messages.portfolio_description') }}</p>
        </div>

        <div x-data="{ filter: 'all' }">
            <!-- Filters -->
            <div class="flex flex-wrap justify-center gap-4 mb-12" data-aos="fade-up">
                <button @click="filter = 'all'" :class="{ 'bg-accent text-dark': filter === 'all', 'bg-card text-gray-400 hover:text-accent': filter !== 'all' }" class="px-6 py-2 rounded-full border border-white/10 transition-colors shadow-sm font-medium">
                    {{ __('messages.all') }}
                </button>
                @foreach(\App\Models\Service::where('is_active', true)->orderBy('sort_order')->get() as $service)
                    <button @click="filter = '{{ $service->id }}'" :class="{ 'bg-accent text-dark': filter === '{{ $service->id }}', 'bg-card text-gray-400 hover:text-accent': filter !== '{{ $service->id }}' }" class="px-6 py-2 rounded-full border border-white/10 transition-colors shadow-sm font-medium">
                        {{ $service->title }}
                    </button>
                @endforeach
            </div>

            <!-- Masonry Grid -->
            <div class="masonry-grid" x-data x-init="let lightbox = new PhotoSwipeLightbox({ gallery: '#portfolio-gallery', children: 'a', pswpModule: () => import('photoswipe') }); lightbox.init();">
                <div id="portfolio-gallery">
                    @foreach(\App\Models\GalleryItem::where('is_active', true)->latest('shoot_date')->get() as $item)
                        @if($media = $item->getFirstMedia('gallery_items_images'))
                            <div class="masonry-item relative group overflow-hidden rounded-lg mb-4" x-show="filter === 'all' || filter === '{{ $item->service_id }}'" x-transition data-aos="zoom-in" data-aos-delay="{{ $loop->index * 50 }}">
                                <a href="{{ $media->getUrl() }}" 
                                   data-pswp-width="{{ $media->getCustomProperty('width', 1920) }}" 
                                   data-pswp-height="{{ $media->getCustomProperty('height', 1080) }}" 
                                   target="_blank" class="block w-full h-full">
                                    <img src="{{ $media->getUrl() }}" alt="{{ $item->title }}" class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy" />
                                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center flex-col text-white p-4">
                                        <h4 class="font-bold text-lg text-center">{{ $item->title }}</h4>
                                        @if($item->location)
                                            <p class="text-sm mt-1 flex items-center"><svg class="w-4 h-4 mr-1 rtl:ml-1 rtl:mr-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>{{ $item->location }}</p>
                                        @endif
                                        @if($item->service)
                                            <span class="text-sm text-accent mt-2 uppercase tracking-widest">{{ $item->service->title }}</span>
                                        @endif
                                    </div>
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
