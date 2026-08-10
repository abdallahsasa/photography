@extends('layouts.app')

@section('title', __('messages.home') . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))

@section('content')
    <!-- Floating Button -->
    @if(\App\Models\Service::whereHas('packages')->where('is_active', true)->exists())
        <div class="fixed bottom-24 right-8 rtl:left-8 rtl:left-auto z-50" data-aos="fade-up" data-aos-delay="500">
            <a href="#pricing-section" class="flex items-center gap-3 bg-gradient-to-r from-accent to-[#D4AF37]/80 text-dark px-6 py-4 rounded-full shadow-[0_0_20px_rgba(212,175,55,0.4)] hover:scale-105 hover:shadow-[0_0_30px_rgba(212,175,55,0.6)] transition-all duration-300 font-bold group">
                <span class="text-sm uppercase tracking-wider">{{ __('messages.pricing') }}</span>
                <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
            </a>
        </div>
    @endif

    <!-- Hero Slider -->
    <div class="relative h-screen min-h-[600px] w-full" x-data="{ swiper: null }"
        x-init="swiper = new Swiper($refs.heroSlider, { modules: [SwiperModules.Navigation, SwiperModules.Pagination, SwiperModules.Autoplay], autoplay: { delay: 5000 }, effect: 'fade', pagination: { el: '.swiper-pagination', clickable: true }, navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' } })">
        <div class="swiper h-full w-full" x-ref="heroSlider">
            <div class="swiper-wrapper">
                @php $heroes = \App\Models\HeroSlider::where('is_active', true)->orderBy('sort_order')->get(); @endphp
                @forelse($heroes as $hero)
                    <div class="swiper-slide relative">
                        @if($hero->hasMedia('hero_images'))
                            <img src="{{ $hero->getFirstMediaUrl('hero_images') }}"
                                class="absolute inset-0 w-full h-full object-cover" alt="{{ $hero->title }}">
                        @else
                            <div class="absolute inset-0 w-full h-full bg-dark"></div>
                        @endif
                        <div class="absolute inset-0 bg-black/50"></div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                            <h1 class="font-serif text-4xl md:text-6xl text-white font-bold mb-4 drop-shadow-lg"
                                data-swiper-parallax="-300">{{ $hero->title }}</h1>
                            @if($hero->subtitle)
                                <p class="text-xl md:text-2xl text-gray-300 mb-8 drop-shadow-md" data-swiper-parallax="-200">
                                    {{ $hero->subtitle }}</p>
                            @endif
                            @if($hero->button_text && $hero->button_url)
                                <a href="{{ $hero->button_url }}"
                                    class="bg-accent text-dark px-8 py-3 rounded-full text-lg font-medium hover:bg-white hover:text-dark transition-colors duration-300"
                                    data-swiper-parallax="-100">
                                    {{ $hero->button_text }}
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="swiper-slide relative bg-dark flex flex-col items-center justify-center text-center px-4">
                        <h1 class="font-serif text-4xl md:text-6xl text-white font-bold mb-4">Timeless Photography</h1>
                        <p class="text-xl md:text-2xl text-gray-300 mb-8">Capturing your best moments</p>
                        <div class="flex space-x-4 rtl:space-x-reverse">
                            <a href="{{ route('services.index') }}"
                                class="bg-accent text-dark px-8 py-3 rounded-full hover:bg-white hover:text-dark transition-colors duration-300">{{ __('messages.view_services') }}</a>
                            <a href="{{ route('pricing') }}"
                                class="bg-white/10 backdrop-blur border border-white/20 text-white px-8 py-3 rounded-full hover:bg-white hover:text-dark transition-colors duration-300">{{ __('messages.view_prices') }}</a>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev !text-white/70 hover:!text-white"></div>
            <div class="swiper-button-next !text-white/70 hover:!text-white"></div>
        </div>
    </div>
    <!-- Services Section with Mini Galleries -->
    <section class="py-20 bg-surface">
        <div class="container mx-auto px-4 md:px-8">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-primary mb-4">{{ __('messages.our_services') }}
                </h2>
                <div class="w-24 h-1 bg-accent mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach(\App\Models\Service::where('is_active', true)->orderBy('sort_order')->take(6)->get() as $service)
                    <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}"
                        class="bg-card rounded-xl overflow-hidden shadow-lg hover:shadow-2xl hover:shadow-accent/5 transition-all duration-300 group border border-white/5">
                        <!-- Mini Gallery Slider -->
                        <div class="relative h-64 w-full" x-data="{ swiper: null }"
                            x-init="swiper = new Swiper($refs.miniSlider, { modules: [SwiperModules.Navigation, SwiperModules.Pagination, SwiperModules.Autoplay], autoplay: { delay: 2500 + (Math.random() * 2000), disableOnInteraction: false }, speed: 1000, pagination: { el: '.swiper-pagination', clickable: true } })">
                            <div class="swiper h-full w-full" x-ref="miniSlider">
                                <div class="swiper-wrapper">
                                    @forelse($service->getMedia('services_gallery') as $media)
                                        <div class="swiper-slide">
                                            <img src="{{ $media->getUrl() }}"
                                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                                alt="{{ $service->title }}">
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

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-primary mb-1">{{ $service->title }}</h3>
                        @if($service->note)
                            <div class="mb-5 w-full bg-red-600 text-white p-4 rounded-xl shadow-[0_0_20px_rgba(220,38,38,0.5)] flex items-center justify-center gap-3 border-2 border-red-400">
                                <svg class="w-6 h-6 flex-shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                <p class="text-lg font-black uppercase tracking-widest leading-tight">{{ $service->note }}</p>
                            </div>
                        @endif
                            <p class="text-gray-500 mb-4 line-clamp-2">{{ $service->short_description }}</p>
                            <div class="flex items-center justify-between border-t border-white/5 pt-4 mt-4">
                                @if($service->starting_price)
                                    <span class="text-accent font-bold">{{ __('messages.starting_from') }}
                                        {{ number_format($service->starting_price) }} {{ __('messages.currency') }}</span>
                                @else
                                    <span></span>
                                @endif
                                <a href="{{ route('services.show', $service->slug) }}"
                                    class="text-gray-400 font-medium hover:text-accent flex items-center space-x-1 rtl:space-x-reverse transition-colors">
                                    <span>{{ __('messages.view_details') }}</span>
                                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                        </path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('services.index') }}"
                    class="inline-block border-2 border-accent/50 text-accent px-8 py-3 rounded-full hover:bg-accent hover:text-dark transition-colors duration-300 font-medium">
                    {{ __('messages.view_all_services') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing-section" class="py-20 bg-dark scroll-mt-24">
        <div class="container mx-auto px-4 md:px-8">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-primary mb-4">{{ __('messages.pricing') }}</h2>
                <div class="w-24 h-1 bg-accent mx-auto mb-8"></div>
                <p class="text-gray-500 max-w-2xl mx-auto">{{ __('messages.pricing_description') ?? 'Choose the perfect package for your needs.' }}</p>
            </div>

            <div class="space-y-24">
                @foreach(\App\Models\Service::whereHas('packages')->where('is_active', true)->orderBy('sort_order')->get() as $service)
                    <div class="mb-24">
                        <h2 class="text-3xl font-serif font-bold text-center text-primary mb-4" data-aos="fade-up">{{ $service->title }}</h2>
                        @if($service->note)
                            <div class="flex justify-center mb-12" data-aos="fade-up" data-aos-delay="100">
                                <div class="inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl bg-red-600 text-white shadow-[0_0_30px_rgba(220,38,38,0.6)] border-2 border-red-400 transform hover:scale-105 transition-transform duration-300">
                                    <svg class="w-8 h-8 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    <span class="text-xl md:text-2xl font-black uppercase tracking-widest">{{ $service->note }}</span>
                                </div>
                            </div>
                        @else
                            <div class="mb-12"></div>
                        @endif
                        @php $pkgCount = $service->packages->count(); @endphp
                        <div class="grid grid-cols-1 md:grid-cols-2 {{ $pkgCount == 1 ? 'lg:grid-cols-1 max-w-md mx-auto' : ($pkgCount == 2 ? 'lg:grid-cols-2 max-w-5xl mx-auto' : 'lg:grid-cols-3') }} gap-8 justify-center">
                            @foreach($service->packages as $package)
                                <div data-aos="fade-up" data-aos-delay="{{ 100 + ($loop->index * 100) }}" class="bg-card rounded-2xl p-8 shadow-lg hover:shadow-2xl hover:shadow-accent/5 transition-all duration-300 relative flex flex-col {{ $package->is_featured ? 'border-2 border-accent scale-105 z-10' : 'border border-white/5' }}">
                                    @if($package->is_featured)
                                        <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-accent text-dark px-6 py-1 rounded-full text-sm font-bold uppercase tracking-wider">
                                            {{ __('messages.popular') }}
                                        </div>
                                    @endif
                                    
                                    <div class="text-center border-b border-white/5 pb-6 mb-6">
                                        <h3 class="text-2xl font-bold text-primary mb-2">{{ $package->title }}</h3>
                                        @if($package->note)
                                            <div class="flex justify-center mb-6">
                                                <div class="w-full bg-red-600 border-2 border-red-400 px-4 py-3 rounded-xl shadow-[0_0_20px_rgba(220,38,38,0.4)] flex items-center justify-center gap-2">
                                                    <svg class="w-6 h-6 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                                    <span class="text-base font-black text-white uppercase tracking-widest text-center">{{ $package->note }}</span>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="mb-4">
                                            <span class="text-4xl font-bold text-accent">{{ number_format($package->price) }} {{ __('messages.currency') }}</span>
                                        </div>
                                    </div>
                                    
                                    <ul class="space-y-4 mb-8 flex-grow text-gray-400">
                                        @if($package->duration)
                                            <li class="flex items-center space-x-3 rtl:space-x-reverse">
                                                <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                <span>{{ $package->duration }}</span>
                                            </li>
                                        @endif
                                        @if($package->edited_photos_count)
                                            <li class="flex items-center space-x-3 rtl:space-x-reverse">
                                                <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                <span>{{ $package->edited_photos_count }} {{ __('messages.edited_photos') }}</span>
                                            </li>
                                        @endif
                                        @if($package->delivery_time)
                                            <li class="flex items-center space-x-3 rtl:space-x-reverse">
                                                <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                                <span>{{ $package->delivery_time }}</span>
                                            </li>
                                        @endif
                                        @if(is_array($package->features))
                                            @foreach($package->features as $feature)
                                                <li class="flex items-start space-x-3 rtl:space-x-reverse">
                                                    <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    <span>{{ $feature }}</span>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                    
                                    @php
                                        $whatsappNumber = preg_replace('/[^0-9]/', '', \App\Models\WebsiteSetting::first()->whatsapp_number ?? '');
                                        $message = app()->getLocale() == 'ar' 
                                            ? "مرحباً، أرغب بحجز باقة: {$package->title} - {$service->title}" 
                                            : "Hello, I would like to book the package: {$package->title} - {$service->title}";
                                        $whatsappUrl = $whatsappNumber ? "https://wa.me/{$whatsappNumber}?text=" . urlencode($message) : '#';
                                    @endphp
                                    <a href="{{ $whatsappUrl }}" target="_blank" class="block w-full py-3 px-4 bg-[#25D366] text-white text-center rounded-lg font-medium hover:bg-green-600 transition-colors mt-auto flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 2.51 1.411 4.29 1.412 5.51-.001 9.99-4.48 9.993-9.99.002-2.67-1.037-5.18-2.92-7.065C16.03 1.626 13.52 1.002 10.9 1c-5.51.001-9.99 4.48-9.993 9.99-.001 2.015.528 3.99 1.538 5.748l-.997 3.646 3.738-.98z"/></svg>
                                        {{ __('messages.book_package') }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Behind the Lens Assembly Section -->
    <section class="relative h-[250vh] bg-neutral-950 text-white select-none" id="camera-assembly-section" x-data="{ 
        progress: 0,
        handleScroll() {
            const rect = $el.getBoundingClientRect();
            const start = rect.top;
            const scrollDistance = rect.height - window.innerHeight;
            if (scrollDistance > 0) {
                this.progress = Math.min(Math.max(-start / scrollDistance, 0), 1);
            }
        }
    }" @scroll.window="handleScroll()">

        <!-- Sticky Content Wrapper -->
        <div class="sticky top-0 h-screen w-full flex items-center overflow-hidden bg-neutral-950"
            style="background: radial-gradient(circle at center, #262626 0%, #0a0a0a 100%);">
            <!-- Retro Futuristic Tech Grid Background -->
            <div
                class="absolute inset-0 opacity-10 bg-[linear-gradient(to_right,#808080_1px,transparent_1px),linear-gradient(to_bottom,#808080_1px,transparent_1px)] bg-[size:40px_40px]">
            </div>

            <div
                class="container mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-12 items-center h-full relative z-10">
                <!-- Text Steps (Left) -->
                <div class="relative h-[50vh] md:h-[60vh] flex flex-col justify-center order-2 md:order-1">
                    <!-- Step 1 -->
                    <div class="absolute inset-0 flex flex-col justify-center transition-all duration-500 transform"
                        :class="progress < 0.35 ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-4 pointer-events-none'">
                        <span class="text-accent text-sm font-bold tracking-widest uppercase mb-2">01 / OPTICS</span>
                        <h3 class="font-serif text-3xl md:text-5xl font-bold mb-4">Precision Glass</h3>
                        <p class="text-gray-400 text-lg leading-relaxed max-w-md">
                            Every shot begins with state-of-the-art optical components designed to capture every photon with
                            perfect fidelity.
                        </p>
                    </div>

                    <!-- Step 2 -->
                    <div class="absolute inset-0 flex flex-col justify-center transition-all duration-500 transform"
                        :class="(progress >= 0.35 && progress < 0.7) ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4 pointer-events-none'"
                        x-cloak>
                        <span class="text-accent text-sm font-bold tracking-widest uppercase mb-2">02 / BAYONET LOCK</span>
                        <h3 class="font-serif text-3xl md:text-5xl font-bold mb-4">Tactile Connection</h3>
                        <p class="text-gray-400 text-lg leading-relaxed max-w-md">
                            As the lens aligns to the body, mechanical and electronic elements sync to guarantee microsecond
                            communication.
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="absolute inset-0 flex flex-col justify-center transition-all duration-500 transform"
                        :class="progress >= 0.7 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4 pointer-events-none'"
                        x-cloak>
                        <span class="text-accent text-sm font-bold tracking-widest uppercase mb-2">03 / CREATION</span>
                        <h3 class="font-serif text-3xl md:text-5xl font-bold mb-4">Locked & Ready</h3>
                        <p class="text-gray-400 text-lg leading-relaxed max-w-md">
                            Fully connected and calibrated. Ready to tell your story under any light, in any condition.
                        </p>
                    </div>
                </div>

                <!-- Camera & Lens Assembly (Right) -->
                <div class="relative flex items-center justify-center h-[40vh] md:h-[70vh] order-1 md:order-2">
                    <!-- Camera Glow effect in background -->
                    <div class="absolute w-60 h-60 md:w-80 md:h-80 rounded-full bg-accent/25 blur-3xl transition-transform duration-500"
                        :style="'transform: scale(' + (0.8 + progress * 0.4) + ')'"></div>

                    <!-- Assembly Layer Container -->
                    <div class="relative w-[280px] h-[280px] md:w-[480px] md:h-[480px] flex items-center justify-center">
                        <!-- Layer 1: Camera Body (Static/Base) -->
                        <img src="{{ asset('images/camera_body.png') }}" alt="Camera Body"
                            class="absolute w-[200px] md:w-[380px] h-auto z-10 drop-shadow-[0_15px_30px_rgba(0,0,0,0.8)] filter brightness-95"
                            :style="'transform: translate3d(0, 0, 0) scale(' + (0.9 + progress * 0.1) + ')'">

                        <!-- Layer 2: Connecting Lens (Animated) -->
                        <img src="{{ asset('images/camera_lens.png') }}" alt="Camera Lens"
                            class="absolute w-[150px] md:w-[280px] h-auto z-20 drop-shadow-[0_25px_50px_rgba(0,0,0,0.9)]"
                            :style="'transform: translate3d(0, 0, 0) scale(' + (2.2 - progress * 1.2) + ') rotate(' + ((1 - progress) * 60) + 'deg); opacity: ' + (0.2 + progress * 0.8) + ';'"
                            :class="progress === 1 ? 'filter drop-shadow-[0_0_15px_rgba(212,175,55,0.3)]' : ''">
                    </div>
                </div>
            </div>

            <!-- Subtle Scroll Progress Bar at the bottom of Section -->
            <div class="absolute bottom-0 left-0 h-1 bg-accent transition-all duration-100"
                :style="`width: ${progress * 100}%`"></div>
        </div>
    </section>


    <!-- Featured Gallery Masonry Preview -->
    <section class="py-20 bg-dark">
        <div class="container mx-auto px-4 md:px-8">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-primary mb-4">
                    {{ __('messages.featured_gallery') }}</h2>
                <div class="w-24 h-1 bg-accent mx-auto"></div>
            </div>

            <div class="masonry-grid">
                <div id="featured-gallery">
                    @foreach(\App\Models\GalleryItem::where('is_featured', true)->where('is_active', true)->take(9)->get() as $item)
                        @if($media = $item->getFirstMedia('gallery_items_images'))
                            <div class="masonry-item relative group overflow-hidden rounded-lg" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 50 }}">
                                <a href="{{ $media->getUrl() }}" 
                                    data-fancybox="featured-gallery" 
                                    data-caption="{{ $item->title }}" 
                                    class="block w-full h-full">
                                    <img src="{{ $media->getUrl() }}" alt="{{ $item->title }}"
                                        class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-110"
                                        loading="lazy" />
                                    <div
                                        class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center flex-col text-white p-4">
                                        <h4 class="font-bold text-lg text-center">{{ $item->title }}</h4>
                                        @if($item->service)
                                            <span class="text-sm text-accent mt-2">{{ $item->service->title }}</span>
                                        @endif
                                    </div>
                                </a>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('gallery') }}"
                    class="inline-block bg-accent text-dark px-8 py-3 rounded-full hover:bg-primary transition-colors duration-300 font-medium">
                    {{ __('messages.view_full_gallery') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-20 bg-surface">
        <div class="container mx-auto px-4 md:px-8">
            <div class="text-center mb-16" data-aos="fade-down">
                <h2 class="font-serif text-3xl md:text-4xl font-bold text-primary mb-4">
                    {{ __('messages.client_testimonials') }}</h2>
                <div class="w-24 h-1 bg-accent mx-auto"></div>
            </div>

            <div class="relative max-w-4xl mx-auto" data-aos="zoom-in" x-data="{ swiper: null }"
                x-init="swiper = new Swiper($refs.testimonialSlider, { modules: [SwiperModules.Navigation, SwiperModules.Pagination, SwiperModules.Autoplay], autoplay: { delay: 6000 }, pagination: { el: '.swiper-pagination', clickable: true } })">
                <div class="swiper" x-ref="testimonialSlider">
                    <div class="swiper-wrapper mb-12">
                        @forelse(\App\Models\Testimonial::where('is_active', true)->get() as $testimonial)
                            <div class="swiper-slide text-center px-4 md:px-12">
                                <div class="text-accent mb-6 flex justify-center">
                                    @for($i = 0; $i < $testimonial->rating; $i++)
                                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                            <path
                                                d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                        </svg>
                                    @endfor
                                </div>
                                <p class="text-xl md:text-2xl font-serif italic text-gray-400 mb-8 leading-relaxed">
                                    "{{ $testimonial->text }}"</p>
                                <div class="flex items-center justify-center space-x-4 rtl:space-x-reverse">
                                    @if($testimonial->hasMedia('testimonials_photos'))
                                        <img src="{{ $testimonial->getFirstMediaUrl('testimonials_photos') }}"
                                            class="w-16 h-16 rounded-full object-cover border-2 border-accent">
                                    @endif
                                    <div class="text-start rtl:text-end">
                                        <h4 class="font-bold text-lg text-primary">{{ $testimonial->client_name }}</h4>
                                        @if($testimonial->service)
                                            <p class="text-sm text-accent">{{ $testimonial->service->title }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="swiper-slide text-center">
                                <p class="text-xl text-gray-600">No testimonials yet.</p>
                            </div>
                        @endforelse
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-24 bg-dark text-center relative overflow-hidden">
        <!-- Decorative elements -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-accent/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2">
        </div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-accent/5 rounded-full blur-3xl translate-x-1/2 translate-y-1/2">
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <h2 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-6">{{ __('messages.ready_to_book') }}</h2>
            <p class="text-xl text-gray-500 mb-10 max-w-2xl mx-auto">{{ __('messages.cta_description') }}</p>
            <div
                class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-6 rtl:space-x-reverse">
                <a href="{{ route('contact') }}"
                    class="w-full sm:w-auto bg-accent text-dark px-10 py-4 rounded-full text-lg font-bold hover:bg-primary transition-colors duration-300 shadow-xl">
                    {{ __('messages.contact_us') }}
                </a>
                @php $whatsapp = \App\Models\WebsiteSetting::first()?->whatsapp_number; @endphp
                @if($whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank"
                        class="w-full sm:w-auto bg-[#25D366] text-white px-10 py-4 rounded-full text-lg font-bold hover:bg-[#128C7E] transition-colors duration-300 shadow-xl flex items-center justify-center space-x-2 rtl:space-x-reverse">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.418-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.031 22.069c-1.771 0-3.421-.453-4.839-1.233l-5.385 1.413 1.44-5.234c-.84-1.464-1.321-3.155-1.321-4.966 0-5.518 4.482-10 10-10s10 4.482 10 10-4.482 10-10 10z" />
                        </svg>
                        <span>WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </section>
@endsection