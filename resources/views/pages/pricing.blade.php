@extends('layouts.app')

@section('title', __('messages.pricing') . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))

@section('content')
<div class="bg-gray-50 py-20 min-h-screen">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center mb-16">
            <h1 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-4">{{ __('messages.investment') }}</h1>
            <div class="w-24 h-1 bg-accent mx-auto mb-8"></div>
            <p class="text-gray-600 max-w-2xl mx-auto">{{ __('messages.pricing_description') }}</p>
        </div>

        <div class="space-y-24">
            @foreach(\App\Models\Service::whereHas('packages')->where('is_active', true)->orderBy('sort_order')->get() as $service)
                <div>
                    <h2 class="text-3xl font-serif font-bold text-center text-primary mb-12">{{ $service->title }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-center">
                        @foreach($service->packages as $package)
                            <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-shadow duration-300 relative flex flex-col {{ $package->is_featured ? 'border-2 border-accent scale-105 z-10' : 'border border-gray-100' }}">
                                @if($package->is_featured)
                                    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-accent text-white px-6 py-1 rounded-full text-sm font-bold uppercase tracking-wider">
                                        {{ __('messages.popular') }}
                                    </div>
                                @endif
                                
                                <div class="text-center border-b border-gray-100 pb-6 mb-6">
                                    <h3 class="text-2xl font-bold text-primary mb-2">{{ $package->title }}</h3>
                                    <div class="mt-4 flex justify-center items-baseline">
                                        <span class="text-4xl font-bold text-accent">${{ number_format($package->price) }}</span>
                                    </div>
                                </div>
                                
                                <ul class="space-y-4 mb-8 flex-grow">
                                    @if($package->duration)
                                        <li class="flex items-center space-x-3 rtl:space-x-reverse text-gray-700">
                                            <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <span>{{ $package->duration }}</span>
                                        </li>
                                    @endif
                                    @if($package->edited_photos_count)
                                        <li class="flex items-center space-x-3 rtl:space-x-reverse text-gray-700">
                                            <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span>{{ $package->edited_photos_count }} {{ __('messages.edited_photos') }}</span>
                                        </li>
                                    @endif
                                    @if($package->delivery_time)
                                        <li class="flex items-center space-x-3 rtl:space-x-reverse text-gray-700">
                                            <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                                            <span>{{ $package->delivery_time }}</span>
                                        </li>
                                    @endif
                                    @if(is_array($package->features))
                                        @foreach($package->features as $feature)
                                            <li class="flex items-start space-x-3 rtl:space-x-reverse text-gray-700">
                                                <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                <span>{{ $feature }}</span>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                                
                                <a href="{{ route('services.show', $service->slug) }}" class="block w-full py-3 px-4 bg-primary text-white text-center rounded-lg font-medium hover:bg-accent transition-colors mt-auto">
                                    {{ __('messages.book_package') }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-20 text-center bg-primary text-white rounded-2xl p-12 shadow-xl">
            <h2 class="text-3xl font-serif font-bold mb-4">{{ __('messages.custom_quote_title') }}</h2>
            <p class="text-gray-300 mb-8 max-w-2xl mx-auto">{{ __('messages.custom_quote_desc') }}</p>
            <a href="{{ route('contact') }}" class="inline-block bg-accent text-white px-10 py-4 rounded-full text-lg font-bold hover:bg-white hover:text-primary transition-colors duration-300">
                {{ __('messages.request_custom_quote') }}
            </a>
        </div>
    </div>
</div>
@endsection
