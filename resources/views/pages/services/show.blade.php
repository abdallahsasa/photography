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
            <div class="mb-8 flex justify-center" data-aos="fade-up" data-aos-delay="100">
                <div class="inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl bg-red-600 text-white shadow-[0_0_30px_rgba(220,38,38,0.6)] border-2 border-red-400 transform hover:scale-105 transition-transform duration-300">
                    <svg class="w-8 h-8 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span class="text-xl md:text-2xl font-black uppercase tracking-widest">{{ $service->note }}</span>
                </div>
            </div>
        @endif
        <p class="text-xl md:text-2xl text-gray-400 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="200">{{ $service->short_description }}</p>
    </div>
</div>

<!-- Floating Button -->
@if($service->packages->count() > 0)
    <div class="fixed bottom-8 right-8 rtl:left-8 rtl:right-auto z-50" data-aos="fade-up" data-aos-delay="500">
        <a href="#pricing-section" class="flex items-center gap-3 bg-gradient-to-r from-accent to-[#D4AF37]/80 text-dark px-6 py-4 rounded-full shadow-[0_0_20px_rgba(212,175,55,0.4)] hover:scale-105 hover:shadow-[0_0_30px_rgba(212,175,55,0.6)] transition-all duration-300 font-bold group">
            <span class="text-sm uppercase tracking-wider">{{ __('messages.pricing_packages') }}</span>
            <svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </a>
    </div>
@endif

<div class="container mx-auto px-4 md:px-8 py-16 space-y-24">
    
    <!-- Gallery & Description Section -->
    <div class="space-y-16">
        
        <!-- Gallery -->
        @if($service->hasMedia('services_gallery'))
        <div>
            <div class="text-center mb-10" data-aos="fade-down">
                <h2 class="text-3xl md:text-4xl font-bold text-primary">{{ __('messages.gallery') }}</h2>
                <div class="w-24 h-1 bg-accent mx-auto mt-4"></div>
            </div>
            <div id="service-gallery" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($service->getMedia('services_gallery') as $media)
                    <a href="{{ $media->getUrl() }}" 
                       data-fancybox="service-gallery" 
                       data-caption="{{ $service->title }}" 
                       class="block aspect-square overflow-hidden rounded-xl group relative" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 50 }}">
                        <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $service->title }}">
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <svg class="w-8 h-8 text-white opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Description -->
        @if($service->description)
        <div class="max-w-5xl mx-auto bg-card p-8 md:p-12 rounded-3xl shadow-xl border border-white/5 relative overflow-hidden" data-aos="fade-up">
             <!-- Background decoration -->
             <div class="absolute -top-32 -right-32 w-64 h-64 bg-accent/5 rounded-full blur-3xl"></div>
             
             <h2 class="text-2xl font-bold text-primary mb-6">{{ __('messages.description') }}</h2>
             <div class="prose prose-lg max-w-none text-gray-400 leading-relaxed">
                 {!! nl2br(e($service->description)) !!}
             </div>
        </div>
        @endif
    </div>

    <!-- Pricing Packages Section -->
    @if($service->packages->count() > 0)
    <div id="pricing-section" class="pt-12 scroll-mt-24">
        <div class="text-center mb-16" data-aos="fade-down">
            <h2 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-4">{{ __('messages.pricing_packages') }}</h2>
            <div class="w-24 h-1 bg-accent mx-auto mt-4"></div>
            <p class="text-gray-500 mt-6 max-w-2xl mx-auto text-lg">{{ __('messages.choose_package') ?? 'Select a package that best fits your needs' }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-{{ min($service->packages->count(), 3) }} gap-8 max-w-7xl mx-auto {{ $service->packages->count() == 1 ? 'place-items-center' : '' }}">
            @foreach($service->packages as $package)
                <div data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}" class="w-full {{ $service->packages->count() == 1 ? 'max-w-md' : '' }} bg-card p-8 rounded-3xl shadow-lg border border-white/5 hover:-translate-y-2 transition-transform duration-500 {{ $package->is_featured ? 'ring-2 ring-accent relative shadow-[0_10px_30px_rgba(212,175,55,0.15)]' : '' }}">
                    @if($package->is_featured)
                        <span class="absolute -top-4 left-1/2 -translate-x-1/2 bg-accent text-dark px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">{{ __('messages.popular') }}</span>
                    @endif
                    <h4 class="text-2xl font-bold text-primary text-center mb-2">{{ $package->title }}</h4>
                    @if($package->note)
                        <div class="flex justify-center mb-6">
                            <div class="w-full bg-red-600 border-2 border-red-400 px-4 py-3 rounded-xl shadow-[0_0_20px_rgba(220,38,38,0.4)] flex items-center justify-center gap-2">
                                <svg class="w-6 h-6 text-white animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                <span class="text-base font-black text-white uppercase tracking-widest text-center">{{ $package->note }}</span>
                            </div>
                        </div>
                    @else
                        <div class="h-8 mb-6"></div> <!-- Spacer if no note -->
                    @endif
                    <div class="text-center mb-8 pb-8 border-b border-white/10">
                        <span class="text-4xl font-bold text-accent">{{ number_format($package->price) }}</span>
                        <span class="text-xl text-accent/80">{{ __('messages.currency') }}</span>
                    </div>
                    
                    <ul class="space-y-4 mb-10 text-gray-400">
                        @if($package->duration)
                            <li class="flex items-start gap-3"><div class="mt-1 bg-accent/10 p-1 rounded text-accent"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div><span>{{ $package->duration }}</span></li>
                        @endif
                        @if($package->edited_photos_count)
                            <li class="flex items-start gap-3"><div class="mt-1 bg-accent/10 p-1 rounded text-accent"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg></div><span>{{ $package->edited_photos_count }} {{ __('messages.edited_photos') }}</span></li>
                        @endif
                        @if($package->delivery_time)
                            <li class="flex items-start gap-3"><div class="mt-1 bg-accent/10 p-1 rounded text-accent"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg></div><span>{{ $package->delivery_time }}</span></li>
                        @endif
                        @if(is_array($package->features))
                            @foreach($package->features as $feature)
                                <li class="flex items-start gap-3"><div class="mt-1 bg-green-500/10 p-1 rounded text-green-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></div><span>{{ $feature }}</span></li>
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
                    <a href="{{ $whatsappUrl }}" target="_blank" class="block w-full py-4 px-4 bg-gradient-to-r from-[#25D366] to-[#1DA851] text-white text-center rounded-xl font-bold hover:shadow-lg hover:shadow-[#25D366]/30 transition-all duration-300 flex items-center justify-center gap-2 group">
                        <svg class="w-6 h-6 fill-current group-hover:scale-110 transition-transform" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 2.51 1.411 4.29 1.412 5.51-.001 9.99-4.48 9.993-9.99.002-2.67-1.037-5.18-2.92-7.065C16.03 1.626 13.52 1.002 10.9 1c-5.51.001-9.99 4.48-9.993 9.99-.001 2.015.528 3.99 1.538 5.748l-.997 3.646 3.738-.98z"/></svg>
                        {{ __('messages.book_package') }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- FAQs -->
    @if($service->faqs->count() > 0)
        <div class="max-w-4xl mx-auto pt-12" x-data="{ active: null }">
            <div class="text-center mb-12" data-aos="fade-down">
                <h2 class="text-3xl font-bold text-primary mb-4">{{ __('messages.faqs') }}</h2>
                <div class="w-16 h-1 bg-accent mx-auto"></div>
            </div>
            <div class="space-y-4">
                @foreach($service->faqs as $index => $faq)
                    <div class="bg-card rounded-2xl overflow-hidden shadow-md border border-white/5" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <button @click="active = active === {{ $index }} ? null : {{ $index }}" class="w-full text-start px-8 py-5 hover:bg-surface font-bold text-primary flex justify-between items-center transition-colors">
                            <span>{{ $faq->question }}</span>
                            <div class="bg-accent/10 p-2 rounded-full text-accent ml-4 rtl:mr-4 rtl:ml-0 shrink-0">
                                <svg class="w-5 h-5 transform transition-transform duration-300" :class="{'rotate-180': active === {{ $index }}}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </button>
                        <div x-show="active === {{ $index }}" x-collapse x-cloak>
                            <div class="px-8 pb-6 pt-2 text-gray-400 leading-relaxed border-t border-white/5 mx-8 mt-2">
                                {{ $faq->answer }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
