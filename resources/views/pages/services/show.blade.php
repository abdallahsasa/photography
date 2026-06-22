@extends('layouts.app')

@section('title', $service->seo_title ?? $service->title . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))
@section('meta_description', $service->seo_description ?? $service->short_description)

@section('content')
<!-- Service Hero -->
<div class="bg-primary text-white py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        @if($media = $service->getFirstMedia('services_gallery'))
            <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover blur-sm">
        @endif
    </div>
    <div class="container mx-auto px-4 md:px-8 relative z-10 text-center">
        <h1 class="font-serif text-4xl md:text-6xl font-bold mb-6">{{ $service->title }}</h1>
        <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto">{{ $service->short_description }}</p>
    </div>
</div>

<div class="container mx-auto px-4 md:px-8 py-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-12">
            
            <!-- Gallery -->
            <div x-data x-init="let lightbox = new PhotoSwipeLightbox({ gallery: '#service-gallery', children: 'a', pswpModule: () => import('photoswipe') }); lightbox.init();">
                <h2 class="text-2xl font-bold text-primary mb-6 border-b pb-2">{{ __('messages.gallery') }}</h2>
                <div id="service-gallery" class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($service->getMedia('services_gallery') as $media)
                        <a href="{{ $media->getUrl() }}" 
                           data-pswp-width="{{ $media->getCustomProperty('width', 1920) }}" 
                           data-pswp-height="{{ $media->getCustomProperty('height', 1080) }}" 
                           target="_blank" class="block aspect-square overflow-hidden rounded-lg group">
                            <img src="{{ $media->getUrl() }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" alt="{{ $service->title }}">
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Description -->
            <div>
                <h2 class="text-2xl font-bold text-primary mb-6 border-b pb-2">{{ __('messages.description') }}</h2>
                <div class="prose max-w-none text-gray-700 leading-relaxed">
                    {!! nl2br(e($service->description)) !!}
                </div>
            </div>

            <!-- FAQs -->
            @if($service->faqs->count() > 0)
                <div x-data="{ active: null }">
                    <h2 class="text-2xl font-bold text-primary mb-6 border-b pb-2">{{ __('messages.faqs') }}</h2>
                    <div class="space-y-4">
                        @foreach($service->faqs as $index => $faq)
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                <button @click="active = active === {{ $index }} ? null : {{ $index }}" class="w-full text-start px-6 py-4 bg-gray-50 hover:bg-gray-100 font-medium text-primary flex justify-between items-center transition-colors">
                                    <span>{{ $faq->question }}</span>
                                    <svg class="w-5 h-5 transform transition-transform duration-300" :class="{'rotate-180': active === {{ $index }}}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div x-show="active === {{ $index }}" x-collapse x-cloak>
                                    <div class="px-6 py-4 bg-white text-gray-600">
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
                <div class="bg-gray-50 rounded-xl p-6 shadow-md border border-gray-100">
                    <h3 class="text-xl font-bold text-primary mb-6 text-center uppercase tracking-wider">{{ __('messages.pricing_packages') }}</h3>
                    <div class="space-y-6">
                        @foreach($service->packages as $package)
                            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 {{ $package->is_featured ? 'ring-2 ring-accent relative' : '' }}">
                                @if($package->is_featured)
                                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-accent text-white px-3 py-1 rounded-full text-xs font-bold uppercase">{{ __('messages.popular') }}</span>
                                @endif
                                <h4 class="text-lg font-bold text-primary text-center">{{ $package->title }}</h4>
                                <div class="text-center mt-2 mb-4">
                                    <span class="text-3xl font-bold text-accent">${{ number_format($package->price) }}</span>
                                </div>
                                
                                <ul class="space-y-3 mb-6 text-sm text-gray-600">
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
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Contact Form -->
            <div class="bg-primary text-white rounded-xl p-8 shadow-xl">
                <h3 class="text-2xl font-serif font-bold mb-2">{{ __('messages.book_this_service') }}</h3>
                <p class="text-sm text-gray-300 mb-6">{{ __('messages.fill_form_to_book') }}</p>
                
                @if(session('success'))
                    <div class="bg-green-500/20 border border-green-500 text-green-100 p-4 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="service_id" value="{{ $service->id }}">
                    
                    <div>
                        <input type="text" name="name" required placeholder="{{ __('messages.your_name') }}" class="w-full bg-white/10 border border-white/20 rounded-md px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-accent">
                    </div>
                    <div>
                        <input type="email" name="email" required placeholder="{{ __('messages.your_email') }}" class="w-full bg-white/10 border border-white/20 rounded-md px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-accent">
                    </div>
                    <div>
                        <input type="text" name="phone" placeholder="{{ __('messages.your_phone') }}" class="w-full bg-white/10 border border-white/20 rounded-md px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-accent">
                    </div>
                    <div>
                        <input type="date" name="event_date" class="w-full bg-white/10 border border-white/20 rounded-md px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-accent [color-scheme:dark]">
                    </div>
                    <div>
                        <textarea name="message" rows="4" required placeholder="{{ __('messages.your_message') }}" class="w-full bg-white/10 border border-white/20 rounded-md px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-accent"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-accent text-white font-bold py-3 rounded-md hover:bg-white hover:text-primary transition-colors duration-300 uppercase tracking-widest">
                        {{ __('messages.send_request') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
