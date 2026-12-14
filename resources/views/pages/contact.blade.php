@extends('layouts.app')

@section('title', __('messages.contact') . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark pt-[7em] pb-20 min-h-screen">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center mb-16" data-aos="fade-down">
            <h1 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-4">{{ __('messages.contact_us') }}</h1>
            <div class="w-24 h-1 bg-accent mx-auto mb-8"></div>
            <p class="text-gray-500 max-w-2xl mx-auto">{{ __('messages.contact_description') }}</p>
        </div>

        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <!-- Contact Information -->
            @php $settings = \App\Models\WebsiteSetting::first(); @endphp
            
            <div class="bg-card p-8 md:p-16 rounded-3xl shadow-2xl border border-white/5 relative overflow-hidden">
                <!-- Background decoration -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-accent/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-accent/5 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-12 gap-x-8 relative z-10">
                    @if($settings?->phone)
                    <div class="flex flex-col items-center text-center space-y-4 group">
                        <div class="bg-accent/10 p-5 rounded-2xl text-accent shadow-inner group-hover:-translate-y-2 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-primary text-xl mb-2">{{ __('messages.phone') }}</h4>
                            <a href="tel:{{ $settings->phone }}" class="text-gray-400 hover:text-accent transition-colors text-lg" dir="ltr">{{ $settings->phone }}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($settings?->whatsapp_number)
                    <div class="flex flex-col items-center text-center space-y-4 group">
                        <div class="bg-[#25D366]/10 p-5 rounded-2xl text-[#25D366] shadow-inner group-hover:-translate-y-2 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.418-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.031 22.069c-1.771 0-3.421-.453-4.839-1.233l-5.385 1.413 1.44-5.234c-.84-1.464-1.321-3.155-1.321-4.966 0-5.518 4.482-10 10-10s10 4.482 10 10-4.482 10-10 10z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-primary text-xl mb-2">WhatsApp</h4>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp_number) }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-[#25D366] transition-colors text-lg" dir="ltr">{{ $settings->whatsapp_number }}</a>
                        </div>
                    </div>
                    @endif

                    @if($settings?->instagram_link)
                    <div class="flex flex-col items-center text-center space-y-4 group">
                        <div class="bg-[#E1306C]/10 p-5 rounded-2xl text-[#E1306C] shadow-inner group-hover:-translate-y-2 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-primary text-xl mb-2">Instagram</h4>
                            <a href="{{ $settings->instagram_link }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-[#E1306C] transition-colors text-lg" dir="ltr">@<span>{{ explode('.com/', rtrim($settings->instagram_link, '/'))[1] ?? 'Instagram' }}</span></a>
                        </div>
                    </div>
                    @endif

                    @if($settings?->email)
                    <div class="flex flex-col items-center text-center space-y-4 group">
                        <div class="bg-accent/10 p-5 rounded-2xl text-accent shadow-inner group-hover:-translate-y-2 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-primary text-xl mb-2">{{ __('messages.email') }}</h4>
                            <a href="mailto:{{ $settings->email }}" class="text-gray-400 hover:text-accent transition-colors text-lg">{{ $settings->email }}</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($settings?->address)
                    <div class="flex flex-col items-center text-center space-y-4 md:col-span-2 mt-4 pt-12 border-t border-white/5 group">
                        <div class="bg-accent/10 p-5 rounded-2xl text-accent shadow-inner group-hover:-translate-y-2 transition-transform duration-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-primary text-xl mb-2">{{ __('messages.address') }}</h4>
                            <p class="text-gray-400 text-lg max-w-md mx-auto">{{ $settings->address }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
