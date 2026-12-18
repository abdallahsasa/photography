@extends('layouts.app')

@php
    $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
    $heroes = \App\Models\HeroSlider::with('media')->where('is_active', true)->orderBy('sort_order')->get();
    $featuredGallery = \App\Models\GalleryItem::with(['media', 'service'])->where('is_featured', true)->where('is_active', true)->latest()->take(6)->get();
    $services = \App\Models\Service::with(['media', 'packages'])->where('is_active', true)->orderBy('sort_order')->take(6)->get();
    $featuredPackages = \App\Models\ServicePackage::with(['service', 'activeAddons'])
        ->whereHas('service', fn ($q) => $q->where('is_active', true))
        ->orderByDesc('is_featured')
        ->orderBy('sort_order')
        ->take(3)
        ->get();
    $testimonials = \App\Models\Testimonial::with(['media', 'service'])->where('is_active', true)->get();
    $faqs = \App\Models\Faq::orderBy('sort_order')->take(5)->get();
    $whatsapp = $settings?->whatsapp_number;
    $cleanWa = preg_replace('/[^0-9]/', '', (string) $whatsapp);
@endphp

@section('title', __('messages.home') . ' - ' . ($settings->site_name ?? config('app.name')))

@section('content')
    <!-- 1. Mobile-First Compact Editorial Hero -->
    <section
        class="relative min-h-[52svh] sm:min-h-[56svh] md:min-h-[62svh] max-h-[640px] w-full overflow-hidden bg-dark"
        x-data="{ swiper: null }"
        x-init="if ($refs.heroSlider && $refs.heroSlider.querySelectorAll('.swiper-slide').length > 1) { swiper = new Swiper($refs.heroSlider, { modules: [SwiperModules.Navigation, SwiperModules.Pagination, SwiperModules.Autoplay], autoplay: { delay: 5500, disableOnInteraction: true }, pagination: { el: '.swiper-pagination', clickable: true }, navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' } }); }"
    >
        <div class="swiper h-full min-h-[52svh] sm:min-h-[56svh] md:min-h-[62svh] max-h-[640px] w-full" x-ref="heroSlider">
            <div class="swiper-wrapper">
                @forelse($heroes as $hero)
                    @php
                        $desktopMedia = $hero->getFirstMedia('hero_images');
                        $mobileMedia = $hero->getFirstMedia('hero_images_mobile') ?? $desktopMedia;
                        $desktopUrl = \App\Support\MediaHelper::url($desktopMedia, 'hero_desktop');
                        $mobileUrl = \App\Support\MediaHelper::url($mobileMedia, 'hero_mobile');
                    @endphp
                    <div class="swiper-slide relative min-h-[52svh] sm:min-h-[56svh] md:min-h-[62svh] max-h-[640px] flex items-end md:items-center">
                        @if($desktopUrl || $mobileUrl)
                            <picture>
                                @if($mobileUrl)
                                    <source media="(max-width: 767px)" srcset="{{ $mobileUrl }}">
                                @endif
                                <img
                                    src="{{ $desktopUrl ?? $mobileUrl }}"
                                    alt="{{ $hero->title }}"
                                    class="absolute inset-0 w-full h-full object-cover {{ $hero->focalPointClass() }}"
                                    @if($loop->first) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif
                                >
                            </picture>
                        @else
                            <div class="absolute inset-0 bg-surface"></div>
                        @endif

                        <!-- Editorial Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-dark via-dark/60 to-dark/25 md:bg-gradient-to-r md:from-dark/80 md:via-dark/50 md:to-dark/30"></div>

                        <div class="container-editorial relative z-10 pb-10 pt-14 md:py-16 text-center md:text-start">
                            <div class="max-w-2xl mx-auto md:mx-0">
                                @if(config('app.christmas_effect', true))
                                    <div class="inline-flex items-center gap-2 rounded-full border border-accent/40 bg-dark/70 backdrop-blur-md px-3.5 py-1 text-xs font-medium text-accent mb-3">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M19.07 4.93L4.93 19.07"/>
                                        </svg>
                                        <span>{{ __('messages.christmas_badge') }}</span>
                                    </div>
                                @endif

                                @if($settings?->address)
                                    <p class="text-xs sm:text-sm font-medium text-accent/90 tracking-wide mb-2">
                                        {{ $settings->site_name ?? config('app.name') }} · {{ $settings->address }}
                                    </p>
                                @endif

                                @if($loop->first)
                                    <h1 class="heading-hero font-serif font-bold text-primary mb-3">{{ $hero->title }}</h1>
                                @else
                                    <h2 class="heading-hero font-serif font-bold text-primary mb-3">{{ $hero->title }}</h2>
                                @endif

                                @if($hero->subtitle)
                                    <p class="text-sm sm:text-base md:text-lg text-gray-200/90 mb-6 leading-relaxed max-w-xl mx-auto md:mx-0">
                                        {{ $hero->subtitle }}
                                    </p>
                                @endif

                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center md:justify-start gap-3">
                                    <a href="{{ route('gallery') }}" class="btn-primary">
                                        {{ __('messages.explore_my_work') }}
                                    </a>
                                    <a href="{{ route('pricing') }}" class="btn-secondary">
                                        {{ __('messages.packages_and_pricing') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="swiper-slide relative min-h-[52svh] max-h-[640px] flex items-center justify-center text-center px-4 bg-dark">
                        <div class="max-w-2xl">
                            <h1 class="heading-hero font-serif font-bold text-primary mb-4">{{ $settings->site_name ?? config('app.name') }}</h1>
                            <p class="text-lg text-gray-300 mb-8">{{ __('messages.cta_description') }}</p>
                            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                                <a href="{{ route('gallery') }}" class="btn-primary w-full sm:w-auto">{{ __('messages.explore_my_work') }}</a>
                                <a href="{{ route('pricing') }}" class="btn-secondary w-full sm:w-auto">{{ __('messages.packages_and_pricing') }}</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            @if($heroes->count() > 1)
                <div class="swiper-pagination"></div>
                <div class="hidden md:flex swiper-button-prev !text-white/70 hover:!text-white"></div>
                <div class="hidden md:flex swiper-button-next !text-white/70 hover:!text-white"></div>
            @endif
        </div>
    </section>

    <!-- 2. Selected Portfolio Photographs -->
    @if($featuredGallery->isNotEmpty())
        <section class="section-spacing bg-dark">
            <div class="container-editorial">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 md:mb-12">
                    <div>
                        <h2 class="heading-section font-serif font-bold text-primary">{{ __('messages.featured_gallery') }}</h2>
                        <div class="w-16 h-0.5 bg-accent mt-3"></div>
                    </div>
                    <a href="{{ route('gallery') }}" class="text-sm font-medium text-accent hover:underline inline-flex items-center gap-1">
                        <span>{{ __('messages.view_full_gallery') }}</span>
                        <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <div class="masonry-grid">
                    @foreach($featuredGallery as $item)
                        @if($media = $item->getFirstMedia('gallery_items_images'))
                            @php
                                $thumbUrl = \App\Support\MediaHelper::url($media, 'thumb');
                                $fullUrl = \App\Support\MediaHelper::url($media, 'fullscreen');
                            @endphp
                            <figure class="masonry-item relative group overflow-hidden rounded-xl bg-surface">
                                <a
                                    href="{{ $fullUrl }}"
                                    data-fancybox="featured-gallery"
                                    data-caption="{{ $item->title }}"
                                    class="block w-full"
                                >
                                    <img
                                        src="{{ $thumbUrl }}"
                                        alt="{{ $item->title }}"
                                        class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                    <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent p-3 sm:p-4">
                                        <span class="block text-sm font-semibold text-primary leading-snug">{{ $item->title }}</span>
                                        @if($item->service)
                                            <span class="block text-xs text-accent mt-0.5">{{ $item->service->title }}</span>
                                        @endif
                                    </figcaption>
                                </a>
                            </figure>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 3. Photography Services -->
    @if($services->isNotEmpty())
        <section class="section-spacing bg-surface">
            <div class="container-editorial">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 md:mb-12">
                    <div>
                        <h2 class="heading-section font-serif font-bold text-primary">{{ __('messages.our_services') }}</h2>
                        <div class="w-16 h-0.5 bg-accent mt-3"></div>
                    </div>
                    <a href="{{ route('services.index') }}" class="text-sm font-medium text-accent hover:underline inline-flex items-center gap-1">
                        <span>{{ __('messages.view_all_services') }}</span>
                        <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($services as $service)
                        @php
                            $coverMedia = $service->getFirstMedia('services_gallery');
                            $coverUrl = \App\Support\MediaHelper::url($coverMedia, 'card');
                            $effectiveStart = $service->effectiveStartingPrice();
                        @endphp
                        <article class="flex flex-col bg-card rounded-2xl overflow-hidden border border-white/5 hover:border-accent/30 transition-colors">
                            <a href="{{ route('services.show', $service->slug) }}" class="block relative aspect-[4/3] bg-dark overflow-hidden">
                                @if($coverUrl)
                                    <img src="{{ $coverUrl }}" alt="{{ $service->title }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-[1.03]" loading="lazy" decoding="async">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-600 text-sm">{{ $service->title }}</div>
                                @endif
                            </a>
                            <div class="p-5 flex-1 flex flex-col">
                                <h3 class="text-xl font-bold text-primary mb-2">{{ $service->title }}</h3>
                                @if($service->short_description)
                                    <p class="text-sm text-gray-400 line-clamp-2 mb-4 flex-grow">{{ $service->short_description }}</p>
                                @endif
                                <div class="flex items-center justify-between gap-3 border-t border-white/5 pt-4 mt-auto">
                                    @if($effectiveStart !== null)
                                        <div class="flex flex-col">
                                            <span class="text-xs text-gray-500">{{ __('messages.starting_from') }}</span>
                                            <x-price :amount="$effectiveStart" class="text-base font-bold text-accent" />
                                        </div>
                                    @else
                                        <span></span>
                                    @endif
                                    <a href="{{ route('services.show', $service->slug) }}" class="min-h-[44px] inline-flex items-center gap-1 text-sm font-medium text-primary hover:text-accent transition-colors">
                                        <span>{{ __('messages.view_details') }}</span>
                                        <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 4. Featured Packages -->
    @if($featuredPackages->isNotEmpty())
        <section id="pricing-section" class="section-spacing bg-dark scroll-mt-20">
            <div class="container-editorial">
                <div class="text-center max-w-2xl mx-auto mb-10 md:mb-14">
                    <h2 class="heading-section font-serif font-bold text-primary mb-3">{{ __('messages.featured_packages') }}</h2>
                    <div class="w-16 h-0.5 bg-accent mx-auto mb-4"></div>
                    <p class="text-gray-400">{{ __('messages.pricing_description') }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($featuredPackages as $package)
                        <x-package-card :package="$package" :service="$package->service" :whatsapp-number="$whatsapp" />
                    @endforeach
                </div>

                <div class="text-center mt-10">
                    <a href="{{ route('pricing') }}" class="btn-secondary">
                        {{ __('messages.view_all_packages') }}
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- 5. Behind the Lens (Compact on Mobile, Optimized rAF + Reduced-Motion Scroll Animation on Desktop) -->
    <section
        id="camera-assembly-section"
        class="relative bg-neutral-950 text-white select-none md:h-[160vh] lg:h-[210vh]"
        x-data="{
            progress: 0,
            inView: false,
            ticking: false,
            reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
            isDesktop: window.innerWidth >= 768,
            init() {
                if (this.reducedMotion || !this.isDesktop) {
                    this.progress = 1;
                    return;
                }
                const observer = new IntersectionObserver((entries) => {
                    this.inView = entries[0].isIntersecting;
                }, { rootMargin: '100px' });
                observer.observe(this.$el);
            },
            onScroll() {
                if (this.reducedMotion || !this.isDesktop || !this.inView || this.ticking) return;
                this.ticking = true;
                requestAnimationFrame(() => {
                    const rect = this.$el.getBoundingClientRect();
                    const scrollDistance = rect.height - window.innerHeight;
                    if (scrollDistance > 0) {
                        this.progress = Math.min(Math.max(-rect.top / scrollDistance, 0), 1);
                    }
                    this.ticking = false;
                });
            }
        }"
        @scroll.window.passive="onScroll()"
    >
        <!-- Mobile Compact Presentation (No Scroll Trap!) -->
        <div class="md:hidden container-editorial py-12 text-center">
            <div class="relative mx-auto w-56 h-56 flex items-center justify-center mb-6">
                <div class="absolute w-44 h-44 rounded-full bg-accent/15 blur-2xl"></div>
                <img src="{{ asset('images/camera_body.png') }}" alt="" width="200" height="160" loading="lazy" decoding="async" class="relative w-44 h-auto z-10">
                <img src="{{ asset('images/camera_lens.png') }}" alt="" width="130" height="130" loading="lazy" decoding="async" class="absolute w-28 h-auto z-20">
            </div>
            <p class="text-xs font-semibold text-accent uppercase tracking-widest mb-2">{{ __('messages.camera_step3_tag') }}</p>
            <h2 class="font-serif text-2xl font-bold text-primary mb-3">{{ __('messages.camera_step3_title') }}</h2>
            <p class="text-gray-400 text-sm leading-relaxed max-w-md mx-auto">{{ __('messages.camera_step3_desc') }}</p>
        </div>

        <!-- Tablet & Desktop Sticky Cinematic Experience -->
        <div class="hidden md:flex sticky top-0 h-dvh w-full items-center overflow-hidden bg-neutral-950" style="background: radial-gradient(circle at center, #202020 0%, #0a0a0a 100%);">
            <div class="container-editorial grid grid-cols-2 gap-12 items-center relative z-10">
                <div class="relative h-[50vh] flex flex-col justify-center">
                    <div class="absolute inset-0 flex flex-col justify-center transition-all duration-500" :class="progress < 0.35 ? 'opacity-100 translate-y-0' : 'opacity-0 -translate-y-4 pointer-events-none'">
                        <span class="text-accent text-sm font-bold tracking-widest uppercase mb-2">{{ __('messages.camera_step1_tag') }}</span>
                        <h3 class="font-serif text-4xl font-bold mb-4">{{ __('messages.camera_step1_title') }}</h3>
                        <p class="text-gray-400 text-lg leading-relaxed max-w-md">{{ __('messages.camera_step1_desc') }}</p>
                    </div>
                    <div class="absolute inset-0 flex flex-col justify-center transition-all duration-500" :class="(progress >= 0.35 && progress < 0.7) ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4 pointer-events-none'" x-cloak>
                        <span class="text-accent text-sm font-bold tracking-widest uppercase mb-2">{{ __('messages.camera_step2_tag') }}</span>
                        <h3 class="font-serif text-4xl font-bold mb-4">{{ __('messages.camera_step2_title') }}</h3>
                        <p class="text-gray-400 text-lg leading-relaxed max-w-md">{{ __('messages.camera_step2_desc') }}</p>
                    </div>
                    <div class="absolute inset-0 flex flex-col justify-center transition-all duration-500" :class="progress >= 0.7 ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4 pointer-events-none'" x-cloak>
                        <span class="text-accent text-sm font-bold tracking-widest uppercase mb-2">{{ __('messages.camera_step3_tag') }}</span>
                        <h3 class="font-serif text-4xl font-bold mb-4">{{ __('messages.camera_step3_title') }}</h3>
                        <p class="text-gray-400 text-lg leading-relaxed max-w-md">{{ __('messages.camera_step3_desc') }}</p>
                    </div>
                </div>

                <div class="relative flex items-center justify-center h-[60vh]">
                    <div class="absolute w-72 h-72 rounded-full bg-accent/20 blur-3xl will-change-transform" :style="'transform: scale(' + (0.85 + progress * 0.35) + ')'"></div>
                    <div class="relative w-[380px] h-[380px] lg:w-[440px] lg:h-[440px] flex items-center justify-center">
                        <img src="{{ asset('images/camera_body.png') }}" alt="" width="380" height="300" loading="lazy" decoding="async" class="absolute w-[320px] lg:w-[360px] h-auto z-10 will-change-transform" :style="'transform: translate3d(0,0,0) scale(' + (0.92 + progress * 0.08) + ')'">
                        <img src="{{ asset('images/camera_lens.png') }}" alt="" width="260" height="260" loading="lazy" decoding="async" class="absolute w-[220px] lg:w-[260px] h-auto z-20 will-change-transform" :style="'transform: translate3d(0,0,0) scale(' + (1.9 - progress * 0.9) + ') rotate(' + ((1 - progress) * 45) + 'deg); opacity: ' + (0.25 + progress * 0.75) + ';'">
                    </div>
                </div>
            </div>
            <div class="absolute bottom-0 start-0 h-1 bg-accent" :style="`width: ${progress * 100}%`"></div>
        </div>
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
                    x-init="swiper = new Swiper($refs.testimonialSlider, { modules: [SwiperModules.Navigation, SwiperModules.Pagination, SwiperModules.Autoplay], autoplay: { delay: 7500, disableOnInteraction: true }, pagination: { el: '.swiper-pagination', clickable: true } })"
                >
                    <div class="swiper" x-ref="testimonialSlider">
                        <div class="swiper-wrapper pb-10">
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

    <!-- 7. Short Photographer Introduction -->
    <section class="section-spacing bg-dark">
        <div class="container-editorial max-w-4xl text-center">
            <h2 class="heading-section font-serif font-bold text-primary mb-4">{{ __('messages.about_us') }}</h2>
            <div class="w-16 h-0.5 bg-accent mx-auto mb-6"></div>
            <p class="text-gray-300 text-base sm:text-lg leading-relaxed mb-6">{{ __('messages.about_p1') }}</p>
            <a href="{{ route('about') }}" class="btn-secondary">{{ __('messages.view_details') }}</a>
        </div>
    </section>

    <!-- 8. Frequently Asked Questions -->
    @if($faqs->isNotEmpty())
        <section class="section-spacing bg-surface">
            <div class="container-editorial max-w-3xl" x-data="{ activeFaq: null }">
                <div class="text-center mb-10">
                    <h2 class="heading-section font-serif font-bold text-primary">{{ __('messages.faqs') }}</h2>
                    <div class="w-16 h-0.5 bg-accent mx-auto mt-3"></div>
                </div>
                <div class="space-y-3">
                    @foreach($faqs as $index => $faq)
                        <div class="rounded-2xl bg-card border border-white/5 overflow-hidden">
                            <button
                                type="button"
                                @click="activeFaq = activeFaq === {{ $index }} ? null : {{ $index }}"
                                :aria-expanded="activeFaq === {{ $index }} ? 'true' : 'false'"
                                class="w-full min-h-[56px] text-start px-5 py-4 flex items-center justify-between gap-4 font-semibold text-primary hover:text-accent transition-colors"
                            >
                                <span>{{ $faq->question }}</span>
                                <svg class="w-5 h-5 text-accent shrink-0 transition-transform duration-200" :class="activeFaq === {{ $index }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="activeFaq === {{ $index }}" x-cloak class="px-5 pb-5 text-sm text-gray-400 leading-relaxed border-t border-white/5 pt-3">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 9. Final Booking Call to Action -->
    <section class="section-spacing bg-dark text-center">
        <div class="container-editorial max-w-2xl">
            <h2 class="heading-section font-serif font-bold text-primary mb-4">{{ __('messages.ready_to_book') }}</h2>
            <p class="text-gray-400 text-base sm:text-lg mb-8">{{ __('messages.cta_description') }}</p>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3">
                @if($cleanWa)
                    <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" class="btn-whatsapp">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 2.51 1.411 4.29 1.412 5.51-.001 9.99-4.48 9.993-9.99.002-2.67-1.037-5.18-2.92-7.065C16.03 1.626 13.52 1.002 10.9 1c-5.51.001-9.99 4.48-9.993 9.99-.001 2.015.528 3.99 1.538 5.748l-.997 3.646 3.738-.98z"/></svg>
                        <span>{{ __('messages.book_via_whatsapp') }}</span>
                    </a>
                @endif
                <a href="{{ route('contact') }}" class="btn-primary">
                    {{ __('messages.contact_us') }}
                </a>
            </div>
        </div>
    </section>
@endsection
