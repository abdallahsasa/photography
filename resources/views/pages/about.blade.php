@extends('layouts.app')

@section('title', __('messages.about') . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark pt-[7em] pb-20 min-h-screen">
    <div class="container mx-auto px-4 md:px-8">
        <div class="flex flex-col lg:flex-row items-center lg:items-start gap-16">
            <!-- Left: Image (Placeholder or logo for now) -->
            <div class="w-full lg:w-1/2" data-aos="fade-right">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl aspect-[4/5] bg-surface flex items-center justify-center">
                    @php $settings = \App\Models\WebsiteSetting::first(); @endphp
                    @if($settings && $settings->hasMedia('logo'))
                        <img src="{{ $settings->getFirstMediaUrl('logo') }}" alt="About Us" class="w-full h-full object-cover">
                    @else
                        <!-- Decorative elegant placeholder -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-neutral-900 to-neutral-800"></div>
                        <div class="absolute inset-0 flex items-center justify-center border-8 border-white/5 m-8">
                            <span class="font-serif text-4xl text-gray-600">Photography</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right: Content -->
            <div class="w-full lg:w-1/2 pt-8 lg:pt-16" data-aos="fade-left">
                <h1 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-6">{{ __('messages.about_us') }}</h1>
                <div class="w-20 h-1 bg-accent mb-8"></div>
                
                <div class="prose prose-lg text-gray-400 mb-10 leading-relaxed space-y-6">
                    <p>{{ __('messages.about_p1') }}</p>
                    <p>{{ __('messages.about_p2') }}</p>
                    <p>{{ __('messages.about_p3') }}</p>
                </div>

                <div class="grid grid-cols-2 gap-8 mb-12">
                    <div class="border-l-4 border-accent pl-4 rtl:pl-0 rtl:border-l-0 rtl:border-r-4 rtl:pr-4">
                        <span class="block text-4xl font-bold text-primary mb-1">10+</span>
                        <span class="text-sm text-gray-500 uppercase tracking-wider">{{ __('messages.years_experience') }}</span>
                    </div>
                    <div class="border-l-4 border-accent pl-4 rtl:pl-0 rtl:border-l-0 rtl:border-r-4 rtl:pr-4">
                        <span class="block text-4xl font-bold text-primary mb-1">500+</span>
                        <span class="text-sm text-gray-500 uppercase tracking-wider">{{ __('messages.happy_clients') }}</span>
                    </div>
                </div>

                <a href="{{ route('contact') }}" class="inline-block bg-accent text-dark px-10 py-4 rounded-full text-lg font-bold hover:bg-primary transition-colors duration-300 shadow-lg">
                    {{ __('messages.lets_work_together') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
