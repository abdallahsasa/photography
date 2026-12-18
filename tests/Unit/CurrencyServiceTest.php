<?php

namespace Tests\Unit;

use App\Models\WebsiteSetting;
use App\Services\CurrencyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurrencyServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_converts_old_syp_to_new_syp_and_back_accurately(): void
    {
        $service = app(CurrencyService::class);

        $this->assertSame('15000', $service->oldToNew(1500000));
        $this->assertSame('1500.5', $service->oldToNew(150050));
        $this->assertSame('1500.25', $service->oldToNew(150025));
        $this->assertSame('1500000.00', $service->newToOld(15000));
        $this->assertSame('150050.00', $service->newToOld('1500.5'));
        $this->assertNull($service->oldToNew(null));
        $this->assertNull($service->newToOld(null));
    }

    public function test_converts_old_syp_to_usd_using_configured_exchange_rate(): void
    {
        WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'usd_exchange_rate' => 120,
        ]);

        $service = app(CurrencyService::class);
        $service->clearCache();

        $this->assertTrue($service->isUsdAvailable());
        $this->assertSame('125', $service->oldToUsd(1500000));
        $this->assertSame('125.5', $service->oldToUsd(1506000));
        $this->assertSame('83.33', $service->oldToUsd(1000000));
    }

    public function test_formats_arabic_english_and_turkish_prices_cleanly(): void
    {
        WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'usd_exchange_rate' => 120,
        ]);

        $service = app(CurrencyService::class);
        $service->clearCache();

        // Arabic
        $this->assertSame('15,000 ل.س جديدة', $service->formatFromOld(1500000, CurrencyService::SYP_NEW, 'ar'));
        $this->assertSame('1,500,000 ل.س قديمة', $service->formatFromOld(1500000, CurrencyService::SYP_OLD, 'ar'));
        $this->assertSame('$125', $service->formatFromOld(1500000, CurrencyService::USD, 'ar'));

        // English
        $this->assertSame('15,000 New SYP', $service->formatFromOld(1500000, CurrencyService::SYP_NEW, 'en'));
        $this->assertSame('1,500,000 Old SYP', $service->formatFromOld(1500000, CurrencyService::SYP_OLD, 'en'));
        $this->assertSame('$125', $service->formatFromOld(1500000, CurrencyService::USD, 'en'));

        // Turkish
        $this->assertSame('15,000 Yeni SYP', $service->formatFromOld(1500000, CurrencyService::SYP_NEW, 'tr'));
        $this->assertSame('1,500,000 Eski SYP', $service->formatFromOld(1500000, CurrencyService::SYP_OLD, 'tr'));
        $this->assertSame('$125', $service->formatFromOld(1500000, CurrencyService::USD, 'tr'));

        // Meaningful decimals preserved, trailing zeros stripped
        $this->assertSame('$83.33', $service->formatFromOld(1000000, CurrencyService::USD, 'en'));
        $this->assertSame('$125.5', $service->formatFromOld(1506000, CurrencyService::USD, 'en'));

        // Null prices never display as zero
        $this->assertNull($service->formatFromOld(null, CurrencyService::SYP_NEW, 'en'));
        $this->assertNull($service->formatFromOld('', CurrencyService::SYP_NEW, 'en'));
    }

    public function test_defaults_to_new_syp_and_rejects_invalid_currencies(): void
    {
        $service = app(CurrencyService::class);

        $this->assertSame(CurrencyService::SYP_NEW, $service->resolveCurrency(null));
        $this->assertSame(CurrencyService::SYP_NEW, $service->resolveCurrency('EUR'));
        $this->assertSame(CurrencyService::SYP_NEW, $service->resolveCurrency('INVALID'));
        $this->assertFalse($service->isValidCurrency('EUR'));
    }

    public function test_disables_usd_and_falls_back_when_exchange_rate_is_missing_or_invalid(): void
    {
        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'usd_exchange_rate' => null,
        ]);

        $service = app(CurrencyService::class);
        $service->clearCache();

        $this->assertFalse($service->isUsdAvailable());
        $this->assertFalse($service->isValidCurrency(CurrencyService::USD));
        $this->assertSame(CurrencyService::SYP_NEW, $service->resolveCurrency(CurrencyService::USD));
        $this->assertNull($service->oldToUsd(1500000));
        $this->assertSame('15,000 New SYP', $service->formatFromOld(1500000, CurrencyService::USD, 'en'));

        // Zero exchange rate is also invalid
        $setting->update(['usd_exchange_rate' => 0]);
        $service->clearCache();

        $this->assertFalse($service->isUsdAvailable());
        $this->assertSame(CurrencyService::SYP_NEW, $service->resolveCurrency(CurrencyService::USD));
    }
}
