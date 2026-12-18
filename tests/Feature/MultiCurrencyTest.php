<?php

namespace Tests\Feature;

use App\Filament\Resources\ServicePackageResource\Pages\EditServicePackage;
use App\Filament\Resources\ServiceResource\Pages\EditService;
use App\Filament\Resources\WebsiteSettingResource\Pages\EditWebsiteSetting;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Services\CurrencyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MultiCurrencyTest extends TestCase
{
    use RefreshDatabase;

    private function seedCatalog(?float $usdRate = 120.0): array
    {
        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Studio', 'ar' => 'استوديو', 'tr' => 'Stüdyo'],
            'usd_exchange_rate' => $usdRate,
        ]);

        $service = Service::create([
            'title' => ['en' => 'Wedding', 'ar' => 'زفاف', 'tr' => 'Düğün'],
            'slug' => ['en' => 'wedding', 'ar' => 'wedding-ar', 'tr' => 'dugun'],
            'short_description' => ['en' => 'Short', 'ar' => 'قصير', 'tr' => 'Kısa'],
            'description' => ['en' => 'Desc', 'ar' => 'وصف', 'tr' => 'Açıklama'],
            'starting_price' => 1500000, // Old SYP => 15,000 New SYP => $125 at rate 120
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $package = ServicePackage::create([
            'service_id' => $service->id,
            'title' => ['en' => 'Gold Package', 'ar' => 'الباقة الذهبية', 'tr' => 'Altın Paket'],
            'price' => 1500000, // Old SYP
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        app(CurrencyService::class)->clearCache();

        return compact('setting', 'service', 'package');
    }

    public function test_pages_render_default_new_syp_across_all_locales(): void
    {
        $this->seedCatalog(120.0);

        // Arabic (default locale)
        app()->setLocale('ar');
        $this->get('/pricing')
            ->assertOk()
            ->assertSee('15,000')
            ->assertSee('ل.س جديدة')
            ->assertSee('ليرة سورية جديدة')
            ->assertSee('ليرة سورية قديمة')
            ->assertSee('دولار أمريكي');

        // English
        app()->setLocale('en');
        $this->get('/pricing')
            ->assertOk()
            ->assertSee('15,000')
            ->assertSee('New SYP')
            ->assertSee('New Syrian Pound')
            ->assertSee('Old Syrian Pound')
            ->assertSee('US Dollar');

        // Turkish
        app()->setLocale('tr');
        $this->get('/pricing')
            ->assertOk()
            ->assertSee('15,000')
            ->assertSee('Yeni SYP')
            ->assertSee('Yeni Suriye Lirası')
            ->assertSee('Eski Suriye Lirası')
            ->assertSee('Amerikan Doları');

        // All main pages render formatted prices
        app()->setLocale('ar');
        $this->get('/')->assertOk()->assertSee('15,000');
        $this->get('/services')->assertOk()->assertSee('15,000');
        $this->get('/services/wedding')->assertOk()->assertSee('15,000');
    }

    public function test_currency_preference_cookie_persists_and_updates_rendered_prices(): void
    {
        $this->seedCatalog(120.0);

        $this->postJson('/currency', ['currency' => CurrencyService::USD])
            ->assertOk()
            ->assertJson(['currency' => CurrencyService::USD])
            ->assertPlainCookie(CurrencyService::COOKIE_NAME, CurrencyService::USD);

        app()->setLocale('ar');
        $this->withUnencryptedCookie(CurrencyService::COOKIE_NAME, CurrencyService::USD)
            ->get('/pricing')
            ->assertOk()
            ->assertSee('125')
            ->assertSee('$');

        $this->withUnencryptedCookie(CurrencyService::COOKIE_NAME, CurrencyService::SYP_OLD)
            ->get('/pricing')
            ->assertOk()
            ->assertSee('1,500,000')
            ->assertSee('ل.س قديمة');
    }

    public function test_invalid_or_unavailable_currency_is_rejected_and_falls_back_to_default(): void
    {
        $this->seedCatalog(null);

        $this->postJson('/currency', ['currency' => 'INVALID'])
            ->assertStatus(422);

        $this->postJson('/currency', ['currency' => CurrencyService::USD])
            ->assertStatus(422);

        // Even with a stale USD cookie, server renders New SYP when exchange rate is missing
        app()->setLocale('en');
        $this->withUnencryptedCookie(CurrencyService::COOKIE_NAME, CurrencyService::USD)
            ->get('/pricing')
            ->assertOk()
            ->assertSee('15,000')
            ->assertSee('New SYP');
    }

    public function test_null_prices_are_never_rendered_as_zero(): void
    {
        $this->seedCatalog(120.0);

        $serviceWithNullPrice = Service::create([
            'title' => ['en' => 'Custom Shoot', 'ar' => 'تصوير خاص', 'tr' => 'Özel Çekim'],
            'slug' => ['en' => 'custom-shoot', 'ar' => 'custom-shoot-ar', 'tr' => 'ozel-cekim'],
            'starting_price' => null,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        ServicePackage::create([
            'service_id' => $serviceWithNullPrice->id,
            'title' => ['en' => 'Quote Package', 'ar' => 'باقة خاصة', 'tr' => 'Teklif Paketi'],
            'price' => null,
            'is_featured' => false,
            'sort_order' => 1,
        ]);

        app()->setLocale('en');
        $response = $this->get('/services/custom-shoot')->assertOk();
        $response->assertDontSee('0 New SYP');
    }

    public function test_admin_service_and_package_edit_never_double_converts_prices(): void
    {
        $data = $this->seedCatalog(120.0);
        $admin = User::factory()->create(['email' => 'admin@example.com']);
        config(['auth.admin_emails' => ['admin@example.com']]);
        $this->actingAs($admin);

        // 1. ServiceResource: DB has 1,500,000 Old SYP -> form loads 15000 New SYP
        Livewire::test(EditService::class, ['record' => $data['service']->getRouteKey()])
            ->assertFormSet(['starting_price' => '15000'])
            ->call('save')
            ->assertHasNoFormErrors();

        // Saving unchanged must keep DB value at 1,500,000 (no double conversion)
        $this->assertEquals(1500000.0, (float) $data['service']->fresh()->starting_price);

        // Updating to 20,000 New SYP must store 2,000,000 Old SYP
        Livewire::test(EditService::class, ['record' => $data['service']->getRouteKey()])
            ->fillForm(['starting_price' => 20000])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals(2000000.0, (float) $data['service']->fresh()->starting_price);

        // Re-opening form must show 20000 New SYP again
        Livewire::test(EditService::class, ['record' => $data['service']->getRouteKey()])
            ->assertFormSet(['starting_price' => '20000']);

        // 2. ServicePackageResource: DB has 1,500,000 Old SYP -> form loads 15000 New SYP
        Livewire::test(EditServicePackage::class, ['record' => $data['package']->getRouteKey()])
            ->assertFormSet(['price' => '15000'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals(1500000.0, (float) $data['package']->fresh()->price);

        // Updating package price to 18,500 New SYP stores 1,850,000 Old SYP
        Livewire::test(EditServicePackage::class, ['record' => $data['package']->getRouteKey()])
            ->fillForm(['price' => 18500])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals(1850000.0, (float) $data['package']->fresh()->price);
    }

    public function test_admin_website_settings_validates_exchange_rate_and_tracks_timestamp(): void
    {
        $data = $this->seedCatalog(null);
        $admin = User::factory()->create(['email' => 'admin@example.com']);
        config(['auth.admin_emails' => ['admin@example.com']]);
        $this->actingAs($admin);

        // Zero or negative exchange rate must fail validation
        Livewire::test(EditWebsiteSetting::class, ['record' => $data['setting']->getRouteKey()])
            ->fillForm([
                'exchange_rate_mode' => 'manual',
                'manual_usd_exchange_rate' => 0,
            ])
            ->call('save')
            ->assertHasFormErrors(['manual_usd_exchange_rate']);

        Livewire::test(EditWebsiteSetting::class, ['record' => $data['setting']->getRouteKey()])
            ->fillForm([
                'exchange_rate_mode' => 'manual',
                'manual_usd_exchange_rate' => -10,
            ])
            ->call('save')
            ->assertHasFormErrors(['manual_usd_exchange_rate']);

        // Positive exchange rate saves and sets updated_at timestamp
        Livewire::test(EditWebsiteSetting::class, ['record' => $data['setting']->getRouteKey()])
            ->fillForm([
                'exchange_rate_mode' => 'manual',
                'manual_usd_exchange_rate' => 125.5,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $data['setting']->fresh();
        $this->assertEquals(125.5, (float) $fresh->manual_usd_exchange_rate);
        $this->assertEquals(125.5, (float) $fresh->usd_exchange_rate);
        $this->assertNotNull($fresh->usd_exchange_rate_updated_at);
    }
}
