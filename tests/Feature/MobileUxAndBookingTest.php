<?php

namespace Tests\Feature;

use App\Filament\Resources\PackageAddonResource\Pages\EditPackageAddon;
use App\Models\PackageAddon;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Services\CurrencyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MobileUxAndBookingTest extends TestCase
{
    use RefreshDatabase;

    private function seedData(): array
    {
        $setting = WebsiteSetting::create([
            'site_name' => ['en' => 'Alaa Sasa Photography', 'ar' => 'المصور آلاء الساسة', 'tr' => 'Alaa Sasa Fotoğrafçılık'],
            'whatsapp_number' => '963988824129',
            'phone' => '+963 988 824 129',
            'email' => 'studio@example.com',
            'address' => ['en' => 'Damascus, Syria', 'ar' => 'دمشق، سوريا', 'tr' => 'Şam, Suriye'],
            'exchange_rate_mode' => 'manual',
            'manual_usd_exchange_rate' => 120,
            'usd_exchange_rate' => 120,
        ]);

        $service = Service::create([
            'title' => ['en' => 'Graduation Sessions', 'ar' => 'جلسات التخرج', 'tr' => 'Mezuniyet Çekimleri'],
            'slug' => ['en' => 'graduation', 'ar' => 'graduation-ar', 'tr' => 'mezuniyet'],
            'short_description' => ['en' => 'Graduation portraits', 'ar' => 'تصوير تخرج', 'tr' => 'Mezuniyet portreleri'],
            'starting_price' => null, // Derived automatically from minimum package price
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $package = ServicePackage::create([
            'service_id' => $service->id,
            'title' => ['en' => 'Gold Package', 'ar' => 'الباقة الذهبية', 'tr' => 'Altın Paket'],
            'price' => 1200000, // 12,000 New SYP => $100 at rate 120
            'is_featured' => true,
            'sort_order' => 1,
            'features' => [
                'ar' => ['إمكانية إضافة بوكسات التخرج بسعر ٥٠,٠٠٠ ل.س'],
                'en' => ['Optional graduation boxes 50,000 SYP'],
                'tr' => ['Mezuniyet kutusu'],
            ],
        ]);

        $boxAddon = PackageAddon::create([
            'name' => ['en' => 'Graduation Box', 'ar' => 'بوكسات التخرج', 'tr' => 'Mezuniyet Kutusu'],
            'price' => 60000, // 600 New SYP => $5
            'supports_quantity' => false,
            'max_quantity' => 1,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $photoAddon = PackageAddon::create([
            'name' => ['en' => 'Extra Edited Photo', 'ar' => 'صورة إضافية معدلة', 'tr' => 'Ek Fotoğraf'],
            'price' => 120000, // 1,200 New SYP => $10 each
            'supports_quantity' => true,
            'max_quantity' => 20,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $inactiveAddon = PackageAddon::create([
            'name' => ['en' => 'Disabled Addon', 'ar' => 'إضافة معطلة', 'tr' => 'Pasif'],
            'price' => 900000,
            'supports_quantity' => false,
            'is_active' => false,
            'sort_order' => 3,
        ]);

        $package->addons()->attach([$boxAddon->id, $photoAddon->id, $inactiveAddon->id]);
        app(CurrencyService::class)->clearCache();

        return compact('setting', 'service', 'package', 'boxAddon', 'photoAddon', 'inactiveAddon');
    }

    public function test_all_pages_render_mobile_navigation_accessibility_and_seo_across_locales(): void
    {
        $data = $this->seedData();

        foreach (['ar', 'en', 'tr'] as $locale) {
            app()->setLocale($locale);

            $this->get('/')
                ->assertOk()
                ->assertSee('aria-controls="mobile-nav-drawer"', false)
                ->assertSee('application/ld+json', false)
                ->assertSee('hreflang="ar"', false)
                ->assertSee('hreflang="en"', false)
                ->assertSee('hreflang="tr"', false);

            $this->get('/services')->assertOk()->assertSee('12,000');
            $this->get('/services/' . $data['service']->getTranslation('slug', $locale))->assertOk()->assertSee('12,000');
            $this->get('/gallery')->assertOk();
            $this->get('/pricing?service=' . $data['service']->id)->assertOk()->assertSee('12,000');
            $this->get('/about')->assertOk()->assertDontSee('500+')->assertDontSee('10+');
            $this->get('/contact')->assertOk()->assertSee('963988824129');
        }
    }

    public function test_effective_starting_price_derives_minimum_package_price_when_unset(): void
    {
        $data = $this->seedData();

        $this->assertSame('1200000.00', $data['service']->effectiveStartingPrice());

        // Explicit starting_price is respected when configured
        $data['service']->update(['starting_price' => 950000]);
        $this->assertEquals(950000.0, (float) $data['service']->fresh()->effectiveStartingPrice());
    }

    public function test_authoritative_whatsapp_booking_calculation_and_validation(): void
    {
        $data = $this->seedData();
        $futureDate = now()->addDays(10)->toDateString();

        // Past date rejected
        $this->postJson('/booking/whatsapp-url', [
            'package_id' => $data['package']->id,
            'preferred_date' => now()->subDay()->toDateString(),
        ])->assertStatus(422);

        // Authoritative calculation in USD:
        // Base: 1,200,000 Old SYP ($100) + Box: 60,000 ($5) + 2x Extra Photo: 240,000 ($20) = 1,500,000 Old SYP => $125
        // Duplicate boxAddon and inactiveAddon must be ignored!
        $response = $this->postJson('/booking/whatsapp-url', [
            'package_id' => $data['package']->id,
            'preferred_date' => $futureDate,
            'currency' => CurrencyService::USD,
            'locale' => 'ar',
            'notes' => 'في جامعة دمشق',
            'addons' => [
                ['id' => $data['boxAddon']->id, 'quantity' => 5], // supports_quantity=false => clamped to 1
                ['id' => $data['boxAddon']->id, 'quantity' => 1], // duplicate => ignored
                ['id' => $data['photoAddon']->id, 'quantity' => 2],
                ['id' => $data['inactiveAddon']->id, 'quantity' => 1], // inactive => ignored
            ],
        ])->assertOk();

        $response->assertJson([
            'currency' => CurrencyService::USD,
            'total_old_syp' => '1500000.00',
            'total_formatted' => '$125',
        ]);

        $payload = $response->json();
        $this->assertStringStartsWith('https://wa.me/963988824129?text=', $payload['whatsapp_url']);
        $this->assertStringContainsString('$125', $payload['message']);
        $this->assertStringContainsString($futureDate, $payload['message']);
        $this->assertStringContainsString('بوكسات التخرج', $payload['message']);
        $this->assertStringContainsString('صورة إضافية معدلة × 2', $payload['message']);
    }

    public function test_filament_package_addon_edit_converts_new_syp_to_old_syp_without_double_conversion(): void
    {
        $data = $this->seedData();
        $admin = User::factory()->create(['email' => 'admin@example.com']);
        config(['auth.admin_emails' => ['admin@example.com']]);
        $this->actingAs($admin);

        // DB has 60,000 Old SYP -> form loads 600 New SYP -> saving unchanged preserves 60,000 Old SYP
        Livewire::test(EditPackageAddon::class, ['record' => $data['boxAddon']->getRouteKey()])
            ->assertFormSet(['price' => '600'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals(60000.0, (float) $data['boxAddon']->fresh()->price);

        // Updating to 750 New SYP saves 75,000 Old SYP
        Livewire::test(EditPackageAddon::class, ['record' => $data['boxAddon']->getRouteKey()])
            ->fillForm(['price' => 750])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals(75000.0, (float) $data['boxAddon']->fresh()->price);
    }

    public function test_contact_form_requires_at_least_phone_or_email(): void
    {
        $this->seedData();

        $this->post('/contact', [
            'name' => 'Visitor',
            'message' => 'Hello',
        ])->assertSessionHasErrors(['phone', 'email']);

        $this->post('/contact', [
            'name' => 'Visitor',
            'phone' => '+963900000000',
            'message' => 'Hello',
        ])->assertSessionHasNoErrors();
    }
}
