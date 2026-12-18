# Project Context — Photography Portfolio & Multi-Currency Pricing Website

> **AI Quick-Start:** Read this file first, use the [Feature-to-File Index](#9-feature-to-file-reference-table) to jump directly to relevant files, and treat actual source code as authoritative. Always update this document after modifying architecture, features, or files.

---

## 1. Project Overview & Technology Stack

- **Purpose:** Multilingual photography portfolio, services showcase, pricing packages, gallery, and booking inquiry website with a Filament admin panel and multi-currency pricing (with automatic LiraScope USD exchange rate updates + manual override).
- **Backend:** PHP `^8.2`, Laravel `11` (`laravel/framework`), Filament `3` (`filament/filament`), Spatie Media Library `11`, Spatie Laravel Translatable `6`, Mcamara Laravel Localization `2`.
- **Frontend:** Blade templates, Tailwind CSS `3`, Alpine.js `3`, Vite `6`, Swiper, Fancybox, AOS.
- **Database:** MySQL in production/local (`photography`), SQLite `:memory:` for PHPUnit automated tests.
- **Languages:** Arabic (`ar`, default, RTL), English (`en`, LTR), Turkish (`tr`, LTR).

---

## 2. Project Directory Tree (Key Responsibilities)

```text
.agents/rules/
└── project-context.md                 # Always-on Antigravity workspace rule for PROJECT_CONTEXT.md
app/
├── Console/Commands/
│   ├── ExtractPackageAddonsCommand.php# php artisan addons:extract-from-features {--dry-run}
│   └── UpdateExchangeRateCommand.php  # php artisan exchange-rate:update {--force}
├── Contracts/
│   └── ExchangeRateProviderInterface.php # Swappable provider contract for exchange rate fetching
├── Data/
│   └── ExchangeRateQuote.php          # Readonly quote DTO (rate, source, type, providerTimestampUtc)
├── Exceptions/
│   └── ExchangeRateFetchException.php # Typed provider fetch/validation exception (tracks rate-limiting)
├── Filament/Resources/
│   ├── ContactMessageResource.php     # Admin inbox for contact submissions
│   ├── FaqResource.php                # Translatable FAQs per service
│   ├── GalleryItemResource.php        # Portfolio gallery items + image upload validation
│   ├── HeroSliderResource.php         # Desktop + optional mobile hero images, focal point selector
│   ├── PackageAddonResource.php       # Structured optional add-ons (New SYP admin input, Old SYP DB storage)
│   ├── ServicePackageResource.php     # Packages + add-on assignments; New SYP admin input, Old SYP DB storage
│   ├── ServiceResource.php            # Services; explicit or derived starting_price (New SYP input, Old SYP storage)
│   ├── TestimonialResource.php        # Client reviews + photo upload validation
│   └── WebsiteSettingResource.php     # Site info, logo, portrait, social links, coming soon, Currency & Exchange Rate UI
│       └── Pages/EditWebsiteSetting.php # Mode switching (Manual <-> Automatic), validation, notifications
├── Http/Middleware/
│   ├── CheckComingSoon.php            # Returns 503 coming-soon view when enabled (skips admin/livewire/api)
│   └── SecurityHeaders.php            # Global security headers (X-Frame-Options, nosniff, HSTS, etc.)
├── Models/
│   ├── ContactMessage.php             # Contact form submissions
│   ├── Faq.php                        # Translatable FAQ belonging to Service
│   ├── GalleryItem.php                # Translatable gallery item + WebP conversions (thumb, preview, fullscreen)
│   ├── HeroSlider.php                 # Translatable hero slide + hero_images_mobile, focal_point, WebP conversions
│   ├── PackageAddon.php               # Translatable structured optional add-ons (price in Old SYP)
│   ├── Service.php                    # Translatable service + effectiveStartingPrice() + WebP conversions (card, fullscreen)
│   ├── ServicePackage.php             # Translatable package + addons()/activeAddons() (price in Old SYP)
│   ├── Testimonial.php                # Translatable testimonial + avatar WebP conversion
│   ├── User.php                       # Implements FilamentUser (canAccessPanel via config('auth.admin_emails'))
│   └── WebsiteSetting.php             # Singleton site settings + portrait collection + effective/manual/auto exchange rates
├── Providers/
│   ├── AppServiceProvider.php         # Singletons + request-cached $siteSettings View composer + auth logs
│   └── Filament/AdminPanelProvider.php# Filament /admin panel config + Spatie translatable plugin
├── Services/
│   ├── BookingInquiryService.php      # Authoritative backend WhatsApp inquiry calculation & localized message builder
│   ├── CurrencyService.php            # Centralized currency conversion, formatting, validation, cookie & JS config
│   ├── ExchangeRateService.php        # Automatic/manual orchestration, locking, cooldown, stale checks, cache invalidation
│   └── ExchangeRateProviders/
│       └── LiraScopeProvider.php      # LiraScope API v1 integration (marketRates/cbsRates, buy/sell/mid, strict validation)
├── Support/
│   └── MediaHelper.php                # Safe Spatie conversion URL helper with fallback to original media
└── View/Components/
    └── Price.php                      # Reusable <x-price /> Blade component
bootstrap/
└── app.php                            # Middleware registration, unencrypted selected_currency cookie, exception context
config/
├── auth.php                           # Includes admin_emails allowlist from ADMIN_EMAILS
├── filesystems.php                    # local (storage/app/private), public (public/uploads)
├── laravellocalization.php            # ar (default, hidden in URL), en, tr
├── logging.php                        # Daily rotated laravel & security channels (30 days)
├── media-library.php                  # Allowed image extensions only; no SVG/PDF/Video generators
└── services.php                       # Includes lirascope provider configuration (endpoint, timeouts, bounds, optional keys)
database/
├── migrations/                        # Non-destructive schema migrations
└── seeders/DatabaseSeeder.php         # Multilingual sample catalog (reads ADMIN_EMAIL/ADMIN_PASSWORD)
lang/
├── ar/messages.php                    # Arabic UI, currency & exchange rate strings
├── en/messages.php                    # English UI, currency & exchange rate strings
└── tr/messages.php                    # Turkish UI, currency & exchange rate strings
public/
├── .htaccess                          # Front controller + dotfile blocking
└── uploads/.htaccess                  # Disables PHP/CGI/script execution & directory listing
resources/
├── css/app.css                        # Mobile-first CSS tokens, clamp() headings, safe-area helpers, 2-col masonry, reduced-motion
├── js/app.js                          # Alpine.js stores (currency, ui, booking), Swiper, Fancybox overlay sync
└── views/
    ├── components/                    # header, bottom-nav, booking-sheet, package-card, footer, whatsapp-button, price, currency-switcher
    ├── layouts/app.blade.php          # Main layout, skip-link, hreflang, JSON-LD, window.__CURRENCY_CONFIG__, overlays
    └── pages/                         # home, pricing, gallery, about, contact, coming-soon, services/{index,show}
routes/
├── console.php                        # Artisan commands & Laravel 11 Schedule::command('exchange-rate:update')
└── web.php                            # Localized frontend routes, POST /currency, POST /booking/whatsapp-url, throttled POST /contact
tests/
├── Unit/CurrencyServiceTest.php       # Currency conversion, formatting, fallback unit tests
└── Feature/
    ├── MultiCurrencyTest.php          # Locale, cookie, null-price, and Filament New-SYP edit tests
    ├── ExchangeRateAutomationTest.php # LiraScope HTTP fakes, mode switching, locking, frequency, stale & error tests
    └── MobileUxAndBookingTest.php     # Mobile nav, accessibility, SEO, add-ons, authoritative WhatsApp booking & contact tests
```

---

## 3. Database Structure & Model Relationships

- **`services`**: Translatable JSON (`title`, `note`, `slug`, `short_description`, `description`, `seo_title`, `seo_description`), `starting_price` (`decimal(10,2)`, nullable, **stored in OLD SYP**), `is_active`, `sort_order`, `deleted_at`.
  - Relations: `hasMany(ServicePackage)`, `hasMany(GalleryItem)`, `hasMany(Faq)`, `hasMany(Testimonial)`, Spatie media (`services_gallery`, `seo_images`).
- **`service_packages`**: `service_id` (FK → `services`), translatable JSON (`title`, `note`, `duration`, `delivery_time`, `features`), `price` (`decimal(10,2)`, nullable, **stored in OLD SYP**), `edited_photos_count`, `is_featured`, `sort_order`.
  - Relations: `belongsTo(Service)`.
- **`website_settings`**: Translatable JSON (`site_name`, `address`, `default_seo_title`, `default_seo_description`), contact/social links, `is_coming_soon`, plus currency & exchange rate fields:
  - `usd_exchange_rate` (`decimal(16,4)`, nullable) — **Effective** USD exchange rate in **NEW SYP per 1 USD** (read by `CurrencyService`).
  - `usd_exchange_rate_updated_at` (`timestamp`, nullable, UTC) — Last effective rate update.
  - `exchange_rate_mode` (`string(20)`, default `'manual'`) — `'automatic'` or `'manual'`.
  - `manual_usd_exchange_rate` (`decimal(16,4)`, nullable) — Admin's manual rate (preserved separately when in automatic mode).
  - `auto_usd_exchange_rate` (`decimal(16,4)`, nullable) — Last valid automatic rate fetched from provider (preserved separately when in manual mode).
  - `exchange_rate_source` (`string(32)`, default `'market'`) — `'market'` (`marketRates`) or `'cbs'` (`cbsRates`).
  - `exchange_rate_type` (`string(16)`, default `'mid'`) — `'buy'`, `'sell'`, or `'mid'`.
  - `exchange_rate_update_frequency` (`unsignedInteger`, default `60`) — Minutes (`30`, `60`, `360`, `720`, `1440`).
  - `exchange_rate_last_fetched_at` (`timestamp`, nullable, UTC) — Last successful provider fetch.
  - `exchange_rate_last_attempted_at` (`timestamp`, nullable, UTC) — Last provider fetch attempt.
  - `exchange_rate_provider_timestamp` (`timestamp`, nullable, UTC) — Provider's `timestampUtc`.
  - `exchange_rate_last_status` (`string(32)`, nullable) — `'success'`, `'failed'`, or `'rate_limited'`.
  - `exchange_rate_last_error` (`text`, nullable) — Safe sanitized error summary from last failed attempt.
- **`gallery_items`**, **`faqs`**, **`testimonials`**: Belong to `Service` (nullable FK where applicable); translatable fields; Spatie media collections restricted to safe image MIME types.
- **`hero_sliders`**, **`contact_messages`**, **`users`**, **`media`**.

---

## 4. Routes, Middleware & Application Flow

- **Global Middleware** (`bootstrap/app.php`): `SecurityHeaders`, `EncryptCookies` (excludes `selected_currency`).
- **Web Middleware**: `CheckComingSoon` (shows 503 coming-soon page when `website_settings.is_coming_soon` is true; skips `admin*`, `livewire*`, `api*`).
- **Localization**: `Mcamara\LaravelLocalization` wraps frontend routes (`hideDefaultLocaleInURL = true`, default `ar`).
- **Key Routes** (`routes/web.php`):
  - `GET /`, `/services`, `/services/{slug}` (active only), `/gallery`, `/pricing`, `/about`, `/contact`
  - `POST /contact` (`throttle:5,1`)
  - `POST /currency` (`throttle:60,1`, validates currency and sets 365-day `selected_currency` cookie)
  - `/admin` (Filament panel, protected by `User::canAccessPanel`)

---

## 5. Frontend Architecture & Design System

- **Theme**: Dark luxury palette (`bg-dark`, `bg-surface`, `bg-card`, `text-primary`, `text-secondary`, `text-accent` gold `#D4AF37`, subtle `border-white/5` & `border-white/10`).
- **Typography**: `Cairo` (Arabic), `Inter` (Latin), `Playfair Display` (serif headings) loaded via Bunny Fonts.
- **RTL/LTR**: `<html dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">`; logical spacing (`ms-*`, `end-0`, `rtl:*`); numeric prices isolated with `dir="ltr"`.
- **Interactivity**: Alpine.js (`Alpine.store('currency')`), Swiper sliders, Fancybox lightbox, AOS scroll animations.

---

## 6. Multi-Currency & Exchange Rate Architecture

- **Internal Base Currency**: All `services.starting_price` and `service_packages.price` database columns remain in **OLD Syrian Pounds (SYP)** to avoid data loss and double conversion.
- **Conversion Rules**:
  - `SYP_NEW` (default): `OLD / 100`
  - `SYP_OLD`: `OLD`
  - `USD`: `(OLD / 100) / usd_exchange_rate` (where `usd_exchange_rate` is **NEW SYP per 1 USD**)
- **Provider Integration (`LiraScopeProvider` via `ExchangeRateProviderInterface`)**:
  - Endpoint: `https://lirascope.syria-cloud.sy/api/v1/rates/latest?currencies=USD` (configurable in `config/services.php`).
  - Free tier: 60 req/min, 1,200 req/hour per IP (custom `User-Agent` header included; optional commercial `X-Api-Key`/`X-Api-Secret` supported via env vars).
  - LiraScope returns rates **already denominated in NEW SYP per 1 USD** — never divide API rates by 100.
  - Supports `marketRates` (`market`) and `cbsRates` (`cbs`), and `buy` / `sell` / `mid`.
  - Strict validation rejects invalid JSON, missing USD entry, zero/negative/non-numeric rates, out-of-range denomination (`< min_rate` or `>= max_rate`), invalid/future timestamps, and out-of-order older timestamps.
- **Automatic & Manual Mode Behavior (`ExchangeRateService` + `EditWebsiteSetting`)**:
  - **Automatic Mode:** Scheduled background command fetches rates according to the configured frequency (`30m`, `1h`, `6h`, `12h`, `24h`), updates `auto_usd_exchange_rate` and effective `usd_exchange_rate`, preserves `manual_usd_exchange_rate`, and never calls external APIs on frontend page loads.
  - **Manual Mode:** Uses `manual_usd_exchange_rate` as effective `usd_exchange_rate`, skips scheduled updates, preserves `auto_usd_exchange_rate`, and "Refresh Now" only refreshes provider telemetry without overriding the manual rate.
  - **Mode Switching:** Manual → Automatic fetches a fresh rate immediately and only activates automatic mode on success (on failure preserves manual mode & effective rate). Automatic → Manual restores saved manual rate or validates a newly entered positive rate.
  - **Concurrency & Race Protection:** `Cache::lock('exchange-rate:update-lock', 30)` prevents overlapping updates; `DB::transaction()` + `lockForUpdate()` re-checks `exchange_rate_mode` before writing `usd_exchange_rate`; 15-second cooldown protects the Filament "Refresh Now" action.
  - **Failure & Stale Handling:** Keeps last valid rate on any API/network/429 failure; displays a Filament warning when automatic data is > 24 hours old; disables USD gracefully if no valid rate exists; clears `CurrencyService` cache immediately on every effective rate change.
- **Scheduler & Shared Hosting Cron**:
  - Command: `php artisan exchange-rate:update` (optional `--force` flag).
  - Registered in `routes/console.php` with `Schedule::command('exchange-rate:update')->everyFiveMinutes()->withoutOverlapping(10)`.
  - Shared hosting cron: `* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1`.

---

## 7. Development & Deployment Instructions

```bash
# Local development
composer install
npm install && npm run build
php artisan migrate
php artisan test

# Production deployment
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan view:cache
```

- **Production `.env` requirements**: `APP_ENV=production`, `APP_DEBUG=false`, `FILESYSTEM_DISK=local`, `MEDIA_DISK=public`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`, `LOG_STACK=daily`, `ADMIN_EMAILS=admin@domain.com`.

---

## 8. Known Technical Limitations

- `laravel/framework` is on `v11.57.2` (Laravel 11 has reached end of security fixes; upgrading to Laravel 12 is recommended as a future step).
- `filament/spatie-laravel-translatable-plugin` is marked abandoned upstream in favor of `lara-zeus/spatie-translatable`.
- Local PHP 8.5 emits a benign upstream deprecation notice for `PDO::MYSQL_ATTR_SSL_CA` in `config/database.php` during PHPUnit runs.

---

## 9. Feature-to-File Reference Table

| Feature | Primary Files |
| :--- | :--- |
| Editorial homepage | `resources/views/pages/home.blade.php` (first active hero, manual Swiper/Fancybox, first four ordered services, portrait, testimonials and booking). Shared language menu in `components/language-menu.blade.php`. FAQs in `pages/partials/faq.blade.php` on pricing and contact. |
| Multi-currency core conversion | `app/Services/CurrencyService.php`, `app/Providers/AppServiceProvider.php` |
| Automatic exchange rate provider | `app/Contracts/ExchangeRateProviderInterface.php`, `app/Services/ExchangeRateProviders/LiraScopeProvider.php`, `app/Data/ExchangeRateQuote.php`, `app/Exceptions/ExchangeRateFetchException.php`, `config/services.php` |
| Exchange rate orchestration & locking | `app/Services/ExchangeRateService.php`, `app/Models/WebsiteSetting.php` |
| Scheduled updates & Artisan command | `app/Console/Commands/UpdateExchangeRateCommand.php`, `routes/console.php` |
| Price display component | `app/View/Components/Price.php`, `resources/views/components/price.blade.php` |
| Frontend currency switcher | `resources/views/components/currency-switcher.blade.php`, `resources/js/app.js`, `resources/views/components/header.blade.php`, `resources/views/layouts/app.blade.php` |
| Frontend price pages & booking | `resources/views/components/package-card.blade.php`, `resources/views/components/booking-sheet.blade.php`, `app/Services/BookingInquiryService.php`, `resources/views/pages/home.blade.php`, `resources/views/pages/pricing.blade.php`, `resources/views/pages/services/index.blade.php`, `resources/views/pages/services/show.blade.php` |
| Structured package add-ons | `app/Models/PackageAddon.php`, `app/Filament/Resources/PackageAddonResource.php`, `app/Console/Commands/ExtractPackageAddonsCommand.php`, `database/migrations/2026_12_18_020100_create_package_addons_tables.php` |
| Mobile-first nav, design tokens & media | `resources/css/app.css`, `resources/views/components/header.blade.php`, `resources/views/components/bottom-nav.blade.php`, `app/Support/MediaHelper.php`, `app/Filament/Resources/HeroSliderResource.php` |
| Admin currency & pricing | `app/Filament/Resources/WebsiteSettingResource.php`, `app/Filament/Resources/WebsiteSettingResource/Pages/EditWebsiteSetting.php`, `app/Filament/Resources/ServiceResource.php`, `app/Filament/Resources/ServicePackageResource.php` |
| Localization (AR/EN/TR) | `lang/ar/messages.php`, `lang/en/messages.php`, `lang/tr/messages.php`, `config/laravellocalization.php` |
| Security & logging | `app/Http/Middleware/SecurityHeaders.php`, `public/uploads/.htaccess`, `public/.htaccess`, `app/Models/User.php`, `config/logging.php`, `bootstrap/app.php` |
| Automated tests | `tests/Unit/CurrencyServiceTest.php`, `tests/Feature/MultiCurrencyTest.php`, `tests/Feature/ExchangeRateAutomationTest.php`, `tests/Feature/MobileUxAndBookingTest.php`, `phpunit.xml` |

---

## 10. Development Changelog

- **2026-12-18 (Mobile Bottom Nav Services Tab):** Added Services (`nav_services`) to `resources/views/components/bottom-nav.blade.php` (`grid-cols-5`: Home, Services, Portfolio, Pricing, Book) with AR/EN/TR translations.
- **2026-12-18 (Mobile controls and holidays)** All mobile headers pair currency and language. Homepage-only `christmas-effect.blade.php` runs Dec 1–Jan 7 Damascus time with extra bursts Dec 27–Jan 7, controlled by CHRISTMAS_EFFECT. Reduced motion keeps static ornaments.
- **2026-12-18 (Editorial homepage)** Replaced the seasonal homepage, camera and package sections with a single cover, selected work slider, compact grid and photo CTA. Five bottom destinations including Services. The hero displays the configured address and subtitle with gallery and services links. Missing service covers fall back to the latest active matching gallery image, then the brand mark. No database changes.
- **2026-12-18 (Compact Hero & Christmas 2026 Effect):** Shortened homepage hero (`min-h-[52svh]` mobile / `62svh` desktop, `max-h-[640px]`) and added luxury gold/white CSS snowfall (`christmas-effect.blade.php`) + localized Holiday 2026 hero badge toggled via `CHRISTMAS_EFFECT` (`config/app.php`).
- **2026-12-18 (Mobile-First UI/UX, Add-ons, Smart WhatsApp Booking & Performance):** Added CSS design tokens, safe-area & reduced-motion support, fixed mobile bottom nav (`bottom-nav.blade.php`), accessible mobile drawer (`header.blade.php`), Hero mobile image + focal point (`HeroSliderResource`), structured `PackageAddon` model/resource/extractor command, authoritative `BookingInquiryService` + `POST /booking/whatsapp-url` + `booking-sheet.blade.php`, reusable `package-card.blade.php` (eliminated mobile `scale-105` overflow), 2-column mobile masonry portfolio with category-scoped Fancybox + Load More + "Book a similar session", compact mobile Camera Assembly + rAF/IntersectionObserver desktop animation, responsive WebP Spatie conversions + `MediaHelper`, request-cached `$siteSettings` View composer, removed render-blocking AOS CDN, verified JSON-LD + `hreflang` SEO, removed unverified About stats, and added `MobileUxAndBookingTest` (`26/26` total tests passing, `264` assertions).
- **2026-12-18 (Footer Credit):** Added localized `made_by` credit (`threedigitsoftware`) to `resources/views/components/footer.blade.php` and AR/EN/TR language files.
- **2026-12-18 (Automatic Exchange Rate & Project Knowledge Base):** Created `PROJECT_CONTEXT.md` and `.agents/rules/project-context.md`; added `LiraScopeProvider`, `ExchangeRateService`, `exchange-rate:update` command & Laravel 11 scheduler, non-destructive migration preserving existing manual rates, extended Filament `WebsiteSettingResource` with Automatic/Manual modes, source/type/frequency controls, status panel, 24h stale warning, and Refresh Now action; added AR/EN/TR translations and 8 new automated feature tests (`21/21` total tests passing, `187` assertions).
- **2026-12-18 (Multi-Currency Foundation):** Implemented `CurrencyService`, `<x-price />`, `<x-currency-switcher />`, Alpine.js currency store, Filament New-SYP price editing, manual USD exchange rate setting, AR/EN/TR translations, and unit/feature tests.
- **2026-12-14 (Security & Logging Hardening):** Patched Composer dependencies, hardened uploads (`.htaccess`, MIME/extension allowlists, `FILESYSTEM_DISK=local`), added `FilamentUser` allowlist, added `SecurityHeaders` middleware, throttled contact form, configured daily error & security logs.
