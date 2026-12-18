<?php

namespace Tests\Feature;

use App\Filament\Resources\WebsiteSettingResource\Pages\EditWebsiteSetting;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Services\CurrencyService;
use App\Services\ExchangeRateService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ExchangeRateAutomationTest extends TestCase
{
    use RefreshDatabase;

    private function fakeLiraScopeResponse(
        float $marketBuy = 158.0,
        float $marketSell = 158.5,
        float $marketMid = 158.25,
        float $cbsBuy = 134.0,
        float $cbsSell = 135.0,
        float $cbsMid = 134.5,
        ?string $timestampUtc = null,
    ): array {
        $ts = $timestampUtc ?? CarbonImmutable::now('UTC')->subMinutes(5)->toIso8601String();

        return [
            'disclaimer' => 'LiraScope disclaimer',
            'timestampUtc' => $ts,
            'cbsRates' => [
                [
                    'currency' => 'USD',
                    'buy' => $cbsBuy,
                    'sell' => $cbsSell,
                    'mid' => $cbsMid,
                    'timestampUtc' => $ts,
                    'isManualOverride' => false,
                    'isCalculated' => false,
                ],
            ],
            'marketRates' => [
                [
                    'currency' => 'USD',
                    'buy' => $marketBuy,
                    'sell' => $marketSell,
                    'mid' => $marketMid,
                    'timestampUtc' => $ts,
                    'isManualOverride' => false,
                    'isCalculated' => false,
                ],
            ],
        ];
    }

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create(['email' => 'admin@example.com']);
        config(['auth.admin_emails' => ['admin@example.com']]);
        $this->actingAs($admin);

        return $admin;
    }

    public function test_successful_automatic_update_supports_all_sources_and_types_without_double_division(): void
    {
        Http::fake([
            'https://lirascope.syria-cloud.sy/*' => Http::response(
                $this->fakeLiraScopeResponse(marketBuy: 158.0, marketSell: 159.0, marketMid: 158.5, cbsBuy: 134.0, cbsSell: 135.0, cbsMid: 134.5),
                200
            ),
        ]);

        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'exchange_rate_mode' => ExchangeRateService::MODE_AUTOMATIC,
            'exchange_rate_source' => ExchangeRateService::SOURCE_MARKET,
            'exchange_rate_type' => ExchangeRateService::TYPE_MID,
            'exchange_rate_update_frequency' => 60,
        ]);

        $this->artisan('exchange-rate:update')->assertSuccessful();

        $fresh = $setting->fresh();
        $this->assertEquals(158.5, (float) $fresh->usd_exchange_rate);
        $this->assertEquals(158.5, (float) $fresh->auto_usd_exchange_rate);
        $this->assertSame(ExchangeRateService::STATUS_SUCCESS, $fresh->exchange_rate_last_status);
        $this->assertNotNull($fresh->exchange_rate_last_fetched_at);
        $this->assertNotNull($fresh->exchange_rate_provider_timestamp);
        $this->assertNull($fresh->exchange_rate_last_error);

        // Verify Central Bank + Buy source/type works too
        $fresh->update([
            'exchange_rate_source' => ExchangeRateService::SOURCE_CBS,
            'exchange_rate_type' => ExchangeRateService::TYPE_BUY,
            'exchange_rate_last_fetched_at' => now()->subHours(2),
        ]);

        $this->artisan('exchange-rate:update --force')->assertSuccessful();
        $this->assertEquals(134.0, (float) $setting->fresh()->usd_exchange_rate);
    }

    public function test_manual_override_protection_prevents_scheduled_and_refresh_overwrites(): void
    {
        Http::fake([
            'https://lirascope.syria-cloud.sy/*' => Http::response(
                $this->fakeLiraScopeResponse(marketMid: 160.0),
                200
            ),
        ]);

        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'exchange_rate_mode' => ExchangeRateService::MODE_MANUAL,
            'manual_usd_exchange_rate' => 120.0,
            'usd_exchange_rate' => 120.0,
            'exchange_rate_source' => ExchangeRateService::SOURCE_MARKET,
            'exchange_rate_type' => ExchangeRateService::TYPE_MID,
        ]);

        // Scheduled command must skip in manual mode and make zero HTTP requests
        $this->artisan('exchange-rate:update')->assertSuccessful();
        Http::assertNothingSent();
        $this->assertEquals(120.0, (float) $setting->fresh()->usd_exchange_rate);

        // Refresh Now in manual mode updates auto_usd_exchange_rate & telemetry WITHOUT overriding manual rate
        $result = app(ExchangeRateService::class)->refreshForAdmin($setting, bypassCooldown: true);
        $this->assertSame('updated', $result['status']);

        $fresh = $setting->fresh();
        $this->assertEquals(160.0, (float) $fresh->auto_usd_exchange_rate);
        $this->assertEquals(120.0, (float) $fresh->manual_usd_exchange_rate);
        $this->assertEquals(120.0, (float) $fresh->usd_exchange_rate);
    }

    public function test_switching_between_manual_and_automatic_modes_preserves_rates_safely(): void
    {
        $this->actingAsAdmin();

        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'exchange_rate_mode' => ExchangeRateService::MODE_MANUAL,
            'manual_usd_exchange_rate' => 120.0,
            'usd_exchange_rate' => 120.0,
            'exchange_rate_source' => ExchangeRateService::SOURCE_MARKET,
            'exchange_rate_type' => ExchangeRateService::TYPE_MID,
        ]);

        // 1. Switching Manual -> Automatic when API fails must keep manual mode and preserve 120.0
        // 2. Switching Manual -> Automatic when API succeeds activates automatic mode and preserves manual rate
        config(['services.lirascope.retries' => 0]);

        Http::fake([
            'https://lirascope.syria-cloud.sy/*' => Http::sequence()
                ->push(['error' => 'down'], 503)
                ->push($this->fakeLiraScopeResponse(marketMid: 150.0), 200),
        ]);

        Livewire::test(EditWebsiteSetting::class, ['record' => $setting->getRouteKey()])
            ->fillForm([
                'exchange_rate_mode' => ExchangeRateService::MODE_AUTOMATIC,
                'exchange_rate_source' => ExchangeRateService::SOURCE_MARKET,
                'exchange_rate_type' => ExchangeRateService::TYPE_MID,
                'exchange_rate_update_frequency' => 60,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $afterFailedSwitch = $setting->fresh();
        $this->assertSame(ExchangeRateService::MODE_MANUAL, $afterFailedSwitch->exchange_rate_mode);
        $this->assertEquals(120.0, (float) $afterFailedSwitch->usd_exchange_rate);
        $this->assertSame(ExchangeRateService::STATUS_FAILED, $afterFailedSwitch->exchange_rate_last_status);

        Livewire::test(EditWebsiteSetting::class, ['record' => $setting->getRouteKey()])
            ->fillForm([
                'exchange_rate_mode' => ExchangeRateService::MODE_AUTOMATIC,
                'exchange_rate_source' => ExchangeRateService::SOURCE_MARKET,
                'exchange_rate_type' => ExchangeRateService::TYPE_MID,
                'exchange_rate_update_frequency' => 60,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $afterAuto = $setting->fresh();
        $this->assertSame(ExchangeRateService::MODE_AUTOMATIC, $afterAuto->exchange_rate_mode);
        $this->assertEquals(150.0, (float) $afterAuto->usd_exchange_rate);
        $this->assertEquals(150.0, (float) $afterAuto->auto_usd_exchange_rate);
        $this->assertEquals(120.0, (float) $afterAuto->manual_usd_exchange_rate);

        // 3. Switching Automatic -> Manual restores previous manual rate (120.0) and preserves auto rate (150.0)
        Livewire::test(EditWebsiteSetting::class, ['record' => $setting->getRouteKey()])
            ->fillForm([
                'exchange_rate_mode' => ExchangeRateService::MODE_MANUAL,
                'manual_usd_exchange_rate' => 120.0,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $afterBackToManual = $setting->fresh();
        $this->assertSame(ExchangeRateService::MODE_MANUAL, $afterBackToManual->exchange_rate_mode);
        $this->assertEquals(120.0, (float) $afterBackToManual->usd_exchange_rate);
        $this->assertEquals(150.0, (float) $afterBackToManual->auto_usd_exchange_rate);
    }

    public function test_api_connection_failures_and_rate_limits_preserve_last_valid_rate(): void
    {
        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'exchange_rate_mode' => ExchangeRateService::MODE_AUTOMATIC,
            'auto_usd_exchange_rate' => 145.0,
            'usd_exchange_rate' => 145.0,
            'exchange_rate_source' => ExchangeRateService::SOURCE_MARKET,
            'exchange_rate_type' => ExchangeRateService::TYPE_MID,
        ]);

        config(['services.lirascope.retries' => 0]);

        Http::fake([
            'https://lirascope.syria-cloud.sy/*' => Http::sequence()
                ->pushFailedConnection('Connection timed out')
                ->push(['message' => 'Too Many Requests'], 429),
        ]);

        // Connection exception
        $this->artisan('exchange-rate:update --force')->assertFailed();
        $fresh = $setting->fresh();
        $this->assertEquals(145.0, (float) $fresh->usd_exchange_rate);
        $this->assertSame(ExchangeRateService::STATUS_FAILED, $fresh->exchange_rate_last_status);
        $this->assertNotNull($fresh->exchange_rate_last_error);

        // HTTP 429 rate limited
        $this->artisan('exchange-rate:update --force')->assertFailed();
        $fresh = $setting->fresh();
        $this->assertEquals(145.0, (float) $fresh->usd_exchange_rate);
        $this->assertSame(ExchangeRateService::STATUS_RATE_LIMITED, $fresh->exchange_rate_last_status);
    }

    public function test_rejects_invalid_api_responses_wrong_denomination_and_out_of_order_timestamps(): void
    {
        $nowTs = CarbonImmutable::now('UTC')->subMinutes(10);

        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'exchange_rate_mode' => ExchangeRateService::MODE_AUTOMATIC,
            'auto_usd_exchange_rate' => 150.0,
            'usd_exchange_rate' => 150.0,
            'exchange_rate_source' => ExchangeRateService::SOURCE_MARKET,
            'exchange_rate_type' => ExchangeRateService::TYPE_MID,
            'exchange_rate_provider_timestamp' => $nowTs,
        ]);

        config(['services.lirascope.retries' => 0]);

        Http::fake([
            'https://lirascope.syria-cloud.sy/*' => Http::sequence()
                // Invalid JSON
                ->push('not-json', 200)
                // Missing USD currency
                ->push(['marketRates' => [['currency' => 'EUR', 'mid' => 170, 'timestampUtc' => $nowTs->addMinutes(2)->toIso8601String()]]], 200)
                // Zero rate
                ->push($this->fakeLiraScopeResponse(marketMid: 0), 200)
                // Negative rate
                ->push($this->fakeLiraScopeResponse(marketMid: -50), 200)
                // Wrong denomination (Old SYP scale instead of New SYP)
                ->push($this->fakeLiraScopeResponse(marketMid: 15800), 200)
                // Out-of-order older timestamp
                ->push($this->fakeLiraScopeResponse(marketMid: 152.0, timestampUtc: $nowTs->subHours(2)->toIso8601String()), 200),
        ]);

        for ($i = 0; $i < 6; $i++) {
            $result = app(ExchangeRateService::class)->runScheduledUpdate(force: true);
            $this->assertSame('failed', $result['status']);
            $this->assertEquals(150.0, (float) $setting->fresh()->usd_exchange_rate);
        }
    }

    public function test_stale_rate_detection_and_missing_rate_fallback(): void
    {
        $service = app(ExchangeRateService::class);

        $staleSetting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'exchange_rate_mode' => ExchangeRateService::MODE_AUTOMATIC,
            'auto_usd_exchange_rate' => 150.0,
            'usd_exchange_rate' => 150.0,
            'exchange_rate_last_fetched_at' => now()->subHours(25),
            'exchange_rate_provider_timestamp' => now()->subHours(25),
        ]);

        $this->assertTrue($service->isAutomaticDataStale($staleSetting));

        $staleSetting->update([
            'exchange_rate_last_fetched_at' => now()->subHours(2),
            'exchange_rate_provider_timestamp' => now()->subHours(2),
        ]);

        $this->assertFalse($service->isAutomaticDataStale($staleSetting->fresh()));

        // Missing exchange rate disables USD gracefully while SYP_NEW and SYP_OLD keep working
        $staleSetting->update(['usd_exchange_rate' => null]);
        $currencyService = app(CurrencyService::class);
        $currencyService->clearCache();

        $this->assertFalse($currencyService->isUsdAvailable());
        $this->assertSame('15,000 New SYP', $currencyService->formatFromOld(1500000, CurrencyService::USD, 'en'));
        $this->assertSame('1,500,000 Old SYP', $currencyService->formatFromOld(1500000, CurrencyService::SYP_OLD, 'en'));
    }

    public function test_concurrent_update_protection_and_scheduled_frequency(): void
    {
        Http::fake([
            'https://lirascope.syria-cloud.sy/*' => Http::response(
                $this->fakeLiraScopeResponse(marketMid: 155.0),
                200
            ),
        ]);

        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'exchange_rate_mode' => ExchangeRateService::MODE_AUTOMATIC,
            'auto_usd_exchange_rate' => 150.0,
            'usd_exchange_rate' => 150.0,
            'exchange_rate_source' => ExchangeRateService::SOURCE_MARKET,
            'exchange_rate_type' => ExchangeRateService::TYPE_MID,
            'exchange_rate_update_frequency' => 360, // 6 hours
            'exchange_rate_last_fetched_at' => now()->subHours(2),
            'exchange_rate_last_status' => ExchangeRateService::STATUS_SUCCESS,
        ]);

        $service = app(ExchangeRateService::class);

        // Not due yet (only 2h elapsed out of 6h)
        $this->assertFalse($service->shouldRunScheduledUpdate($setting));
        $skipped = $service->runScheduledUpdate();
        $this->assertSame('skipped', $skipped['status']);
        Http::assertNothingSent();

        // Due after 7 hours
        $setting->update(['exchange_rate_last_fetched_at' => now()->subHours(7)]);
        $this->assertTrue($service->shouldRunScheduledUpdate($setting->fresh()));

        // Simulate concurrent lock held by another worker
        $lock = Cache::lock(ExchangeRateService::LOCK_KEY, 30);
        $this->assertTrue($lock->get());

        try {
            $lockedResult = $service->runScheduledUpdate();
            $this->assertSame('locked', $lockedResult['status']);
            Http::assertNothingSent();
        } finally {
            $lock->release();
        }

        // Once lock is released, scheduled update executes cleanly
        $updatedResult = $service->runScheduledUpdate();
        $this->assertSame('updated', $updatedResult['status']);
        $this->assertEquals(155.0, (float) $setting->fresh()->usd_exchange_rate);
    }

    public function test_cache_invalidation_and_dynamic_usd_conversion_without_modifying_stored_price(): void
    {
        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'exchange_rate_mode' => ExchangeRateService::MODE_MANUAL,
            'manual_usd_exchange_rate' => 120.0,
            'usd_exchange_rate' => 120.0,
        ]);

        $serviceModel = Service::create([
            'title' => ['en' => 'Wedding', 'ar' => 'زفاف', 'tr' => 'Düğün'],
            'slug' => ['en' => 'wedding', 'ar' => 'wedding-ar', 'tr' => 'dugun'],
            'starting_price' => 1500000, // Stored in OLD SYP
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $package = ServicePackage::create([
            'service_id' => $serviceModel->id,
            'title' => ['en' => 'Gold', 'ar' => 'ذهبية', 'tr' => 'Altın'],
            'price' => 1500000, // Stored in OLD SYP
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        $currencyService = app(CurrencyService::class);
        $currencyService->clearCache();

        // At rate 120 New SYP/USD: 1,500,000 OLD SYP => 15,000 NEW SYP => $125
        $this->assertSame('15,000 New SYP', $currencyService->formatFromOld($package->price, CurrencyService::SYP_NEW, 'en'));
        $this->assertSame('$125', $currencyService->formatFromOld($package->price, CurrencyService::USD, 'en'));

        // Change exchange rate to 150 New SYP/USD => cache invalidates automatically => $100, stored price unchanged
        $setting->update([
            'manual_usd_exchange_rate' => 150.0,
            'usd_exchange_rate' => 150.0,
        ]);

        $this->assertSame('$100', $currencyService->formatFromOld($package->price, CurrencyService::USD, 'en'));
        $this->assertEquals(1500000.0, (float) $package->fresh()->price);
        $this->assertEquals(1500000.0, (float) $serviceModel->fresh()->starting_price);
    }
}
