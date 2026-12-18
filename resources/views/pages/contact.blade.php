@extends('layouts.app')

@php
    $settings = $siteSettings ?? \App\Models\WebsiteSetting::first();
    $cleanWa = preg_replace('/[^0-9]/', '', (string) ($settings?->whatsapp_number ?? ''));
@endphp

@section('title', __('messages.contact') . ' - ' . ($settings->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark py-10 md:py-16 min-h-screen">
    <div class="container-editorial max-w-4xl">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h1 class="heading-section font-serif font-bold text-primary mb-3">{{ __('messages.contact_us') }}</h1>
            <div class="w-16 h-0.5 bg-accent mx-auto mb-4"></div>
            <p class="text-gray-400">{{ __('messages.contact_description') }}</p>
        </div>

        <!-- Primary WhatsApp Card -->
        @if($cleanWa)
            <div class="mb-8 rounded-3xl bg-card border border-[#25D366]/30 p-6 sm:p-8 text-center">
                <p class="text-sm text-gray-300 mb-4">{{ __('messages.booking_availability_notice') }}</p>
                <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" class="btn-whatsapp w-full sm:w-auto px-8">
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 2.51 1.411 4.29 1.412 5.51-.001 9.99-4.48 9.993-9.99.002-2.67-1.037-5.18-2.92-7.065C16.03 1.626 13.52 1.002 10.9 1c-5.51.001-9.99 4.48-9.993 9.99-.001 2.015.528 3.99 1.538 5.748l-.997 3.646 3.738-.98z"/></svg>
                    <span>{{ __('messages.book_via_whatsapp') }}</span>
                    <span dir="ltr" class="opacity-90 text-sm">({{ $settings->whatsapp_number }})</span>
                </a>
            </div>
        @endif

        <!-- Direct Contact Details -->
        <div class="bg-card p-6 sm:p-10 rounded-3xl border border-white/5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @if($settings?->phone)
                    <a href="tel:{{ $settings->phone }}" class="flex items-center gap-4 p-4 rounded-2xl bg-surface/70 border border-white/5 hover:border-accent/40 transition-colors min-h-[72px]">
                        <div class="bg-accent/10 p-3.5 rounded-xl text-accent shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">{{ __('messages.phone') }}</p>
                            <p class="text-base font-semibold text-primary truncate" dir="ltr">{{ $settings->phone }}</p>
                        </div>
                    </a>
                @endif

                @if($settings?->email)
                    <a href="mailto:{{ $settings->email }}" class="flex items-center gap-4 p-4 rounded-2xl bg-surface/70 border border-white/5 hover:border-accent/40 transition-colors min-h-[72px]">
                        <div class="bg-accent/10 p-3.5 rounded-xl text-accent shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">{{ __('messages.email') }}</p>
                            <p class="text-base font-semibold text-primary truncate" dir="ltr">{{ $settings->email }}</p>
                        </div>
                    </a>
                @endif

                @if($settings?->instagram_link)
                    <a href="{{ $settings->instagram_link }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-4 p-4 rounded-2xl bg-surface/70 border border-white/5 hover:border-[#E1306C]/40 transition-colors min-h-[72px]">
                        <div class="bg-[#E1306C]/10 p-3.5 rounded-xl text-[#E1306C] shrink-0">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">Instagram</p>
                            <p class="text-base font-semibold text-primary truncate" dir="ltr">{{ '@' . (explode('.com/', rtrim($settings->instagram_link, '/'))[1] ?? 'Instagram') }}</p>
                        </div>
                    </a>
                @endif

                @if($settings?->facebook_link)
                    <a href="{{ $settings->facebook_link }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-4 p-4 rounded-2xl bg-surface/70 border border-white/5 hover:border-accent/40 transition-colors min-h-[72px]">
                        <div class="bg-accent/10 p-3.5 rounded-xl text-accent shrink-0">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">Facebook</p>
                            <p class="text-base font-semibold text-primary truncate">{{ $settings->site_name ?? 'Facebook' }}</p>
                        </div>
                    </a>
                @endif

                @if($settings?->address)
                    <div class="sm:col-span-2 flex items-center gap-4 p-4 rounded-2xl bg-surface/70 border border-white/5">
                        <div class="bg-accent/10 p-3.5 rounded-xl text-accent shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">{{ __('messages.address') }}</p>
                            <p class="text-base font-semibold text-primary">{{ $settings->address }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@include('pages.partials.faq')
@endsection
