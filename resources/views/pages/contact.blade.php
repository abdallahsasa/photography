@extends('layouts.app')

@section('title', __('messages.contact') . ' - ' . (\App\Models\WebsiteSetting::first()->site_name ?? config('app.name')))

@section('content')
<div class="bg-dark pt-[7em] pb-20 min-h-screen">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center mb-16">
            <h1 class="font-serif text-4xl md:text-5xl font-bold text-primary mb-4">{{ __('messages.contact_us') }}</h1>
            <div class="w-24 h-1 bg-accent mx-auto mb-8"></div>
            <p class="text-gray-500 max-w-2xl mx-auto">{{ __('messages.contact_description') }}</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-12 max-w-6xl mx-auto">
            <!-- Contact Information -->
            <div class="w-full lg:w-1/3 space-y-8">
                @php $settings = \App\Models\WebsiteSetting::first(); @endphp
                
                <div class="bg-card p-8 rounded-2xl shadow-lg border border-white/5">
                    <h3 class="text-2xl font-bold text-primary mb-8">{{ __('messages.get_in_touch') }}</h3>
                    
                    <ul class="space-y-6">
                        @if($settings?->phone)
                        <li class="flex items-start space-x-4 rtl:space-x-reverse">
                            <div class="bg-accent/10 p-3 rounded-full text-accent shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-1">{{ __('messages.phone') }}</h4>
                                <p class="text-gray-400" dir="ltr">{{ $settings->phone }}</p>
                            </div>
                        </li>
                        @endif
                        
                        @if($settings?->whatsapp_number)
                        <li class="flex items-start space-x-4 rtl:space-x-reverse">
                            <div class="bg-[#25D366]/10 p-3 rounded-full text-[#25D366] shrink-0">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.418-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.031 22.069c-1.771 0-3.421-.453-4.839-1.233l-5.385 1.413 1.44-5.234c-.84-1.464-1.321-3.155-1.321-4.966 0-5.518 4.482-10 10-10s10 4.482 10 10-4.482 10-10 10z"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-1">WhatsApp</h4>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp_number) }}" target="_blank" class="text-gray-400 hover:text-accent transition-colors" dir="ltr">{{ $settings->whatsapp_number }}</a>
                            </div>
                        </li>
                        @endif

                        @if($settings?->email)
                        <li class="flex items-start space-x-4 rtl:space-x-reverse">
                            <div class="bg-accent/10 p-3 rounded-full text-accent shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-1">{{ __('messages.email') }}</h4>
                                <a href="mailto:{{ $settings->email }}" class="text-gray-400 hover:text-accent transition-colors">{{ $settings->email }}</a>
                            </div>
                        </li>
                        @endif
                        
                        @if($settings?->address)
                        <li class="flex items-start space-x-4 rtl:space-x-reverse">
                            <div class="bg-accent/10 p-3 rounded-full text-accent shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary mb-1">{{ __('messages.address') }}</h4>
                                <p class="text-gray-400">{{ $settings->address }}</p>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="w-full lg:w-2/3">
                <div class="bg-card p-8 md:p-12 rounded-2xl shadow-lg border border-white/5">
                    <h3 class="text-3xl font-serif font-bold text-primary mb-8">{{ __('messages.send_us_a_message') }}</h3>
                    
                    @if(session('success'))
                        <div class="bg-green-900/30 border-l-4 border-green-500 text-green-400 p-4 mb-8 rounded" role="alert">
                            <p class="font-bold">Success</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">{{ __('messages.your_name') }} *</label>
                                <input type="text" name="name" required class="w-full border-white/10 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 px-4 py-3 bg-surface text-primary border">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">{{ __('messages.your_email') }} *</label>
                                <input type="email" name="email" required class="w-full border-white/10 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 px-4 py-3 bg-surface text-primary border">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">{{ __('messages.your_phone') }}</label>
                                <input type="text" name="phone" class="w-full border-white/10 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 px-4 py-3 bg-surface text-primary border">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">{{ __('messages.interested_service') }}</label>
                                <select name="service_id" class="w-full border-white/10 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 px-4 py-3 bg-surface text-primary border">
                                    <option value="">-- {{ __('messages.select_service') }} --</option>
                                    @foreach(\App\Models\Service::where('is_active', true)->get() as $service)
                                        <option value="{{ $service->id }}">{{ $service->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">{{ __('messages.event_date') }}</label>
                            <input type="date" name="event_date" class="w-full border-white/10 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 px-4 py-3 bg-surface text-primary border">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">{{ __('messages.your_message') }} *</label>
                            <textarea name="message" rows="5" required class="w-full border-white/10 rounded-lg shadow-sm focus:border-accent focus:ring focus:ring-accent/20 px-4 py-3 bg-surface text-primary border"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-accent text-dark font-bold py-4 rounded-lg hover:bg-primary transition-colors duration-300 text-lg uppercase tracking-widest shadow-lg">
                            {{ __('messages.send_message') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
