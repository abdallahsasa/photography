<?php

namespace App\Providers;

use App\Contracts\ExchangeRateProviderInterface;
use App\Models\WebsiteSetting;
use App\Services\BookingInquiryService;
use App\Services\CurrencyService;
use App\Services\ExchangeRateProviders\LiraScopeProvider;
use App\Services\ExchangeRateService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CurrencyService::class, fn () => new CurrencyService());
        $this->app->singleton(ExchangeRateProviderInterface::class, fn () => new LiraScopeProvider());
        $this->app->singleton(ExchangeRateService::class, fn ($app) => new ExchangeRateService(
            $app->make(ExchangeRateProviderInterface::class),
            $app->make(CurrencyService::class),
        ));
        $this->app->singleton(BookingInquiryService::class, fn ($app) => new BookingInquiryService(
            $app->make(CurrencyService::class),
        ));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Failed::class, function (Failed $event) {
            Log::channel('security')->warning('Failed login attempt', [
                'email' => $event->credentials['email'] ?? null,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        Event::listen(Lockout::class, function (Lockout $event) {
            Log::channel('security')->warning('Login lockout triggered', [
                'email' => $event->request->input('email'),
                'ip' => $event->request->ip(),
                'user_agent' => $event->request->userAgent(),
            ]);
        });

        Event::listen(Login::class, function (Login $event) {
            Log::channel('security')->info('User logged in', [
                'user_id' => $event->user->getAuthIdentifier(),
                'email' => $event->user->email ?? null,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        });

        // Share request-cached WebsiteSetting across all frontend views (avoids repeated WebsiteSetting::first() queries)
        View::composer(['layouts.*', 'components.*', 'pages.*'], function ($view): void {
            static $cached = false;
            static $settings = null;

            if (! $cached) {
                $cached = true;
                try {
                    if (Schema::hasTable('website_settings')) {
                        $settings = WebsiteSetting::with('media')->first();
                    }
                } catch (\Throwable) {
                    $settings = null;
                }
            }

            $view->with('siteSettings', $settings);
        });
    }
}
