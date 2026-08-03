@extends('layouts.app')

@section('title', $service->seo_title ?? $service->title . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))
@section('meta_description', $service->seo_description ?? $service->short_description)

@section('content')
<!-- Service Hero -->
<div class="bg-surface text-white pt-[7em] pb-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        @if($media = $service->getFirstMedia('services_gallery'))
            <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover blur-sm">
        @endif
    </div>
    <div class="container mx-auto px-4 md:px-8 relative z-10 text-center">
        <h1 class="font-serif text-4xl md:text-6xl font-bold mb-4 text-primary" data-aos="fade-down">{{ $service->title }}</h1>
        @if($service->note)
            <div class="mb-6 inline-flex items-center justify-center gap-2 px-4 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 backdrop-blur-sm" data-aos="fade-up" data-aos-delay="100">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                <span class="text-sm font-bold text-red-500 tracking-wider">{{ $service->note }}</span>
            </div>
        @endif
        <p class="text-xl md:text-2xl text-gray-400 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="200">{{ $service->short_description }}</p>
    </div>
</div>

<div class="container mx-auto px-4 md:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-12">
            
            <!-- Gallery -->
            <div x-data x-init="let lightbox = new PhotoSwipeLightbox({ gallery: '#service-gallery', children: 'a', pswpModule: () => import('photoswipe') }); lightbox.init();">
                <h2 class="text-2xl font-bold text-primary mb-6 border-b border-white/10 pb-2" data-aos="fade-up">{{ __('messages.gallery') }}</h2>
                <div id="service-gallery" class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($service->getMedia('services_gallery') as $media)
                        <a href="{{ $media->getUrl() }}" 
                           data-pswp-width="{{ $media->getCustomProperty('width', 1920) }}" 
                           data-pswp-height="{{ $media->getCustomProperty('height', 1080) }}" 
                           target="_blank" class="block aspect-square overflow-hidden rounded-lg group" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                            <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="{{ $service->title }}">
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Description -->
            <div>
                <h2 class="text-2xl font-bold text-primary mb-6 border-b border-white/10 pb-2" data-aos="fade-up">{{ __('messages.description') }}</h2>
                <div class="prose max-w-none text-gray-400 leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                    {!! nl2br(e($service->description)) !!}
                </div>
            </div>

            <!-- FAQs -->
            @if($service->faqs->count() > 0)
                <div x-data="{ active: null }">
                    <h2 class="text-2xl font-bold text-primary mb-6 border-b border-white/10 pb-2" data-aos="fade-up">{{ __('messages.faqs') }}</h2>
                    <div class="space-y-4">
                        @foreach($service->faqs as $index => $faq)
                            <div class="border border-white/10 rounded-lg overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                                <button @click="active = active === {{ $index }} ? null : {{ $index }}" class="w-full text-start px-6 py-4 bg-card hover:bg-surface font-medium text-primary flex justify-between items-center transition-colors">
                                    <span>{{ $faq->question }}</span>
                                    <svg class="w-5 h-5 transform transition-transform duration-300" :class="{'rotate-180': active === {{ $index }}}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div x-show="active === {{ $index }}" x-collapse x-cloak>
                                    <div class="px-6 py-4 bg-surface text-gray-400">
                                        {{ $faq->answer }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-8">
            
            <!-- Packages -->
            @if($service->packages->count() > 0)
                <div class="bg-card rounded-xl p-6 shadow-md border border-white/5">
                    <h3 class="text-xl font-bold text-primary mb-6 text-center uppercase tracking-wider" data-aos="fade-up">{{ __('messages.pricing_packages') }}</h3>
                    <div class="space-y-6">
                        @foreach($service->packages as $package)
                            <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}" class="bg-surface p-6 rounded-lg shadow-sm border border-white/5 {{ $package->is_featured ? 'ring-2 ring-accent relative' : '' }}">
                                @if($package->is_featured)
                                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-accent text-dark px-3 py-1 rounded-full text-xs font-bold uppercase">{{ __('messages.popular') }}</span>
                                @endif
                                <h4 class="text-lg font-bold text-primary text-center">{{ $package->title }}</h4>
                                @if($package->note)
                                    <div class="flex justify-center mt-2 mb-2">
                                        <div class="inline-flex items-center justify-center gap-1.5 px-3 py-1 rounded-full bg-red-500/10 border border-red-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
                                            <span class="text-[12px] font-bold text-red-500 tracking-wide">{{ $package->note }}</span>
                                        </div>
                                    </div>
                                @endif
                                <div>
                                    <span class="text-3xl font-bold text-accent">{{ number_format($package->price) }} {{ __('messages.currency') }}</span>
                                </div>
                                
                                <ul class="space-y-3 mb-6 text-sm text-gray-400">
                                    @if($package->duration)
                                        <li class="flex items-start space-x-2 rtl:space-x-reverse"><svg class="w-5 h-5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span>{{ $package->duration }}</span></li>
                                    @endif
                                    @if($package->edited_photos_count)
                                        <li class="flex items-start space-x-2 rtl:space-x-reverse"><svg class="w-5 h-5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg><span>{{ $package->edited_photos_count }} {{ __('messages.edited_photos') }}</span></li>
                                    @endif
                                    @if($package->delivery_time)
                                        <li class="flex items-start space-x-2 rtl:space-x-reverse"><svg class="w-5 h-5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg><span>{{ $package->delivery_time }}</span></li>
                                    @endif
                                    @if(is_array($package->features))
                                        @foreach($package->features as $feature)
                                            <li class="flex items-start space-x-2 rtl:space-x-reverse"><svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>{{ $feature }}</span></li>
                                        @endforeach
                                    @endif
                                @php
                                    $whatsappNumber = preg_replace('/[^0-9]/', '', \App\Models\WebsiteSetting::first()->whatsapp_number ?? '');
                                    $message = app()->getLocale() == 'ar' 
                                        ? "مرحباً، أرغب بحجز باقة: {$package->title} - {$service->title}" 
                                        : "Hello, I would like to book the package: {$package->title} - {$service->title}";
                                    $whatsappUrl = $whatsappNumber ? "https://wa.me/{$whatsappNumber}?text=" . urlencode($message) : '#';
                                @endphp
                                <a href="{{ $whatsappUrl }}" target="_blank" class="block w-full py-3 px-4 bg-[#25D366] text-white text-center rounded-lg font-medium hover:bg-green-600 transition-colors mt-4 flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 2.51 1.411 4.29 1.412 5.51-.001 9.99-4.48 9.993-9.99.002-2.67-1.037-5.18-2.92-7.065C16.03 1.626 13.52 1.002 10.9 1c-5.51.001-9.99 4.48-9.993 9.99-.001 2.015.528 3.99 1.538 5.748l-.997 3.646 3.738-.98z"/></svg>
                                    {{ __('messages.book_package') }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif


        </div>
    </div>
</div>
@endsection
