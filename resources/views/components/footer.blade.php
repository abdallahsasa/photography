@php $settings = $siteSettings ?? \App\Models\WebsiteSetting::first(); @endphp
<footer class="{{ request()->routeIs('home') ? 'home-footer' : '' }} bg-surface border-t border-white/5 text-gray-400 py-12 mt-12 md:mt-20 pb-24 lg:pb-12">
    <div class="container-editorial">
        <div class="{{ request()->routeIs('home') ? 'text-center' : 'grid grid-cols-1 md:grid-cols-4 gap-8' }}">
            <!-- Brand & About -->
            <div class="col-span-1 md:col-span-1 text-center md:text-start">
                <h3 class="font-serif text-2xl font-bold text-primary tracking-wider uppercase mb-4">
                    {{ $settings->site_name ?? config('app.name') }}
                </h3>
                <p class="text-sm leading-relaxed mb-6">
                    {{ __('messages.footer_about') ?? 'Capturing your most precious moments with elegance and timeless artistry.' }}
                </p>
                <div class="flex justify-center md:justify-start space-x-4 rtl:space-x-reverse">
                    @if($settings?->instagram_link)
                        <a href="{{ $settings->instagram_link }}" target="_blank" rel="noopener noreferrer"
                            class="hover:text-accent transition-colors">Instagram</a>
                    @endif
                    @if($settings?->facebook_link)
                        <a href="{{ $settings->facebook_link }}" target="_blank" rel="noopener noreferrer"
                            class="hover:text-accent transition-colors">Facebook</a>
                    @endif
                    @if($settings?->tiktok_link)
                        <a href="{{ $settings->tiktok_link }}" target="_blank" rel="noopener noreferrer"
                            class="hover:text-accent transition-colors">TikTok</a>
                    @endif
                </div>
            </div>

            @unless(request()->routeIs('home'))
            <!-- Quick Links -->
            <div class="col-span-1 text-center md:text-start md:rtl:text-end">
                <h4 class="text-primary font-semibold mb-4 tracking-wide uppercase">{{ __('messages.quick_links') }}
                </h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}"
                            class="hover:text-accent transition-colors">{{ __('messages.home') }}</a></li>
                    <li><a href="{{ route('services.index') }}"
                            class="hover:text-accent transition-colors">{{ __('messages.services') }}</a></li>
                    <li><a href="{{ route('gallery') }}"
                            class="hover:text-accent transition-colors">{{ __('messages.gallery') }}</a></li>
                    <li><a href="{{ route('pricing') }}"
                            class="hover:text-accent transition-colors">{{ __('messages.pricing') }}</a></li>
                    <li><a href="{{ route('about') }}"
                            class="hover:text-accent transition-colors">{{ __('messages.about') }}</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="col-span-1 text-center md:text-start md:rtl:text-end">
                <h4 class="text-primary font-semibold mb-4 tracking-wide uppercase">{{ __('messages.services') }}</h4>
                <ul class="space-y-2 text-sm">
                    @foreach(\App\Models\Service::where('is_active', true)->take(5)->get() as $service)
                        <li><a href="{{ route('services.show', $service->slug) }}"
                                class="hover:text-accent transition-colors">{{ $service->title }}</a></li>
                    @endforeach
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-span-1 text-center md:text-start md:rtl:text-end">
                <h4 class="text-primary font-semibold mb-4 tracking-wide uppercase">{{ __('messages.contact') }}</h4>
                <ul class="space-y-3 text-sm">
                    @if($settings?->phone)
                        <li
                            class="flex items-center justify-center md:justify-start md:rtl:justify-end space-x-2 rtl:space-x-reverse">
                            <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                </path>
                            </svg>
                            <span dir="ltr">{{ $settings->phone }}</span>
                        </li>
                    @endif
                    @if($settings?->email)
                        <li
                            class="flex items-center justify-center md:justify-start md:rtl:justify-end space-x-2 rtl:space-x-reverse">
                            <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                            <span>{{ $settings->email }}</span>
                        </li>
                    @endif
                    @if($settings?->address)
                        <li
                            class="flex items-start justify-center md:justify-start md:rtl:justify-end space-x-2 rtl:space-x-reverse">
                            <svg class="w-4 h-4 text-accent mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>{{ $settings->address }}</span>
                        </li>
                    @endif
                </ul>
            </div>
            @endunless
        </div>

        <div class="border-t border-white/5 mt-12 pt-8 text-center text-xs text-gray-600 space-y-2">
            <p>&copy; {{ date('Y') }} {{ $settings->site_name ?? config('app.name') }}.
                {{ __('messages.all_rights_reserved') }}.
            </p>
            <p class="text-gray-500">
                {{ __('messages.made_by') }} <span class="text-accent font-medium tracking-wide"><a
                        href="https://threedigitsoftware.com" target="_blank"
                        rel="noopener noreferrer">Threedigitsoftware</a></span>
            </p>
        </div>
    </div>
</footer>