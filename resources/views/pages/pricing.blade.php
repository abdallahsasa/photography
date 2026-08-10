@extends('layouts.app')

@section('title', __('messages.pricing') . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark pt-[7em] pb-20 min-h-screen">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center mb-16" data-aos="fade-down">
            <h1 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-4">{{ __('messages.investment') }}</h1>
            <div class="w-24 h-1 bg-accent mx-auto mb-8"></div>
            <p class="text-gray-500 max-w-2xl mx-auto">{{ __('messages.pricing_description') }}</p>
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
                                
                                <ul class="space-y-4 mb-8 flex-grow">
                                    @if($package->duration)
                                        <li class="flex items-center space-x-3 rtl:space-x-reverse text-gray-400">
                                            <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span>{{ $package->duration }}</span>
                                        </li>
                                    @endif
                                    @if($package->edited_photos_count)
                                        <li class="flex items-center space-x-3 rtl:space-x-reverse text-gray-400">
                                            <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span>{{ $package->edited_photos_count }} {{ __('messages.edited_photos') }}</span>
                                        </li>
                                    @endif
                                    @if($package->delivery_time)
                                        <li class="flex items-center space-x-3 rtl:space-x-reverse text-gray-400">
                                            <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                            <span>{{ $package->delivery_time }}</span>
                                        </li>
                                    @endif
                                    @if(is_array($package->features))
                                        @foreach($package->features as $feature)
                                            <li class="flex items-start space-x-3 rtl:space-x-reverse text-gray-400">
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

        <div class="mt-20 text-center bg-card text-white rounded-2xl p-12 shadow-xl border border-white/5">
            <h2 class="text-3xl font-serif font-bold mb-4 text-primary">{{ __('messages.custom_quote_title') }}</h2>
            <p class="text-gray-500 mb-8 max-w-2xl mx-auto">{{ __('messages.custom_quote_desc') }}</p>
            <a href="{{ route('contact') }}" class="inline-block bg-accent text-dark px-10 py-4 rounded-full text-lg font-bold hover:bg-primary transition-colors duration-300">
                {{ __('messages.request_custom_quote') }}
            </a>
        </div>
    </div>
</div>
@endsection
