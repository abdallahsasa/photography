<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\GalleryItem;
use App\Models\Testimonial;
use App\Models\HeroSlider;
use App\Models\Faq;
use App\Models\WebsiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    private function tryAttachMedia($model, string $url, string $collection): void
    {
        try {
            $model->addMediaFromUrl($url)
                ->preservingOriginal()
                ->toMediaCollection($collection);
        } catch (\Exception $e) {
            Log::warning("Failed to attach media from {$url} to collection {$collection}: " . $e->getMessage());
        }
    }

    public function run(): void
    {
        // Clean up tables first
        User::query()->delete();
        ServicePackage::query()->delete();
        GalleryItem::query()->delete();
        Testimonial::query()->delete();
        Faq::query()->delete();
        Service::query()->delete();
        WebsiteSetting::query()->delete();
        HeroSlider::query()->delete();

        // Seed Admin User (never use a hardcoded default password)
        $adminEmail = env('ADMIN_EMAIL', 'admin@example.com');
        $adminPassword = env('ADMIN_PASSWORD') ?: Str::password(24);

        User::create([
            'name' => env('ADMIN_NAME', 'Admin'),
            'email' => $adminEmail,
            'password' => Hash::make($adminPassword),
        ]);

        if (! env('ADMIN_PASSWORD') && $this->command) {
            $this->command->warn("Generated random admin password for {$adminEmail}: {$adminPassword}");
        }

        // Settings
        WebsiteSetting::create([
            'site_name' => [
                'en' => 'Alaa Sasa Photographer',
                'ar' => 'المصور الاء الساسة',
                'tr' => 'Alaa Sasa Fotoğrafçılık'
            ],
            'phone' => '+963 988 824 129',
            'whatsapp_number' => '963988824129',
            'email' => 'Alaa.sasa1@gmail.com',
            'address' => [
                'en' => 'Damascus, Syria',
                'ar' => 'دمشق، سوريا',
                'tr' => 'Şam, Suriye'
            ],
            'instagram_link' => 'https://www.instagram.com/alaasasa_photographer/',
            'facebook_link' => 'https://www.facebook.com/profile.php?id=100076249841510',
        ]);

        // Hero Slider
        $hero1 = HeroSlider::create([
            'title' => [
                'en' => 'Capturing Your Best Moments',
                'ar' => 'الحياة لحظة.. التقطها بشغف',
                'tr' => 'En Güzel Anlarınızı Yakalıyoruz'
            ],
            'subtitle' => [
                'en' => 'I believe every photograph should tell a story, and I’m here to make yours unforgettable.',
                'ar' => 'أؤمن أن كل صورة يجب أن تروي قصة، وأنا هنا لأجعل قصتك لا تُنسى. 📸🤍',
                'tr' => 'Her fotoğrafın bir hikaye anlatması gerektiğine inanıyorum ve hikayenizi unutulmaz kılmak için buradayım.'
            ],
            'button_text' => [
                'en' => 'View Services',
                'ar' => 'عرض الخدمات',
                'tr' => 'Hizmetleri Görüntüle'
            ],
            'button_url' => '/services',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $this->tryAttachMedia($hero1, 'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1920', 'hero_images');

        // Service 1: Studio Sessions
        $studioService = Service::create([
            'title' => [
                'en' => 'Studio Sessions',
                'ar' => 'جلسات تصوير الاستوديو',
                'tr' => 'Stüdyo Çekimleri'
            ],
            'slug' => [
                'en' => 'studio-sessions',
                'ar' => 'studio-sessions-ar',
                'tr' => 'studyo-cekimleri'
            ],
            'short_description' => [
                'en' => 'Professional indoor studio photography with creative corner setups and props.',
                'ar' => 'جلسات تصوير داخلية احترافية في الاستوديو مع كورنرات مميزة وإكسسوارات متنوعة.',
                'tr' => 'Yaratıcı köşe kurulumları ve dekorlarla profesyonel iç mekan stüdyo fotoğrafçılığı.'
            ],
            'description' => [
                'en' => 'Professional studio sessions tailored for portraits, graduation, couples, and creative modeling. Features multiple setup corners, modern lighting, and optional printed photo books.',
                'ar' => 'جلسات تصوير استوديو احترافية مصممة للبورتريه والتخرج والكوبلز وجلسات الأزياء. تتميز بكورنرات متعددة وإضاءة حديثة، مع إمكانية إضافة دفاتر صور مطبوعة فاخرة.',
                'tr' => 'Portreler, mezuniyet, çiftler ve yaratıcı modelleme için özel olarak tasarlanmış profesyonel stüdyo çekimleri. Birden fazla kurulum köşesi, modern aydınlatma ve isteğe bağlı basılı fotoğraf kitapları içerir.'
            ],
            'starting_price' => 500000,
            'sort_order' => 1,
        ]);
        $this->tryAttachMedia($studioService, 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=1200', 'services_gallery');

        // Service 1 Packages
        ServicePackage::create([
            'service_id' => $studioService->id,
            'title' => [
                'en' => 'Basic Studio Package (1st Offer)',
                'ar' => 'العرض الأول (جلسة تصوير صور فقط)',
                'tr' => 'Temel Stüdyo Paketi (1. Teklif)'
            ],
            'price' => 500000,
            'duration' => [
                'en' => '3 Corners Setup',
                'ar' => '٣ كورنرات تصوير',
                'tr' => '3 Köşe Kurulumu'
            ],
            'edited_photos_count' => 10,
            'delivery_time' => [
                'en' => '4-5 Days',
                'ar' => '٤ - ٥ أيام لتسليم الصور الخام',
                'tr' => '4-5 Gün'
            ],
            'features' => [
                'en' => [
                    '3 Studio Corners',
                    'Unlimited Photos taken during session',
                    '10 Fully Edited Photos of your choice',
                    'High-Res delivery via Telegram'
                ],
                'ar' => [
                    'تصوير في ٣ كورنرات',
                    'عدد صور مفتوح خلال الجلسة',
                    'تعديل ١٠ صور من اختياركن',
                    'تسليم الصور الخام بدقة عالية عبر التيلغرام'
                ],
                'tr' => [
                    '3 Stüdyo Köşesi',
                    'Çekim boyunca sınırsız fotoğraf çekimi',
                    'Seçtiğiniz 10 adet tam düzenlenmiş fotoğraf',
                    'Telegram üzerinden yüksek çözünürlüklü teslimat'
                ]
            ],
            'sort_order' => 1,
        ]);

        ServicePackage::create([
            'service_id' => $studioService->id,
            'title' => [
                'en' => 'Standard Studio Package (2nd Offer)',
                'ar' => 'العرض الثاني (تصوير مع ريل فيديو)',
                'tr' => 'Standart Stüdyo Paketi (2. Teklif)'
            ],
            'price' => 650000,
            'duration' => [
                'en' => '4 Corners (or 3 + Reel)',
                'ar' => '٤ كورنرات (أو ٣ كورنرات + ريل)',
                'tr' => '4 Köşe (veya 3 + Reel)'
            ],
            'edited_photos_count' => 10,
            'delivery_time' => [
                'en' => '4-5 Days',
                'ar' => '٤ - ٥ أيام لتسليم الصور الخام',
                'tr' => '4-5 Gün'
            ],
            'features' => [
                'en' => [
                    '4 Studio Corners (or swap Reel for a 4th corner)',
                    'Unlimited Photos taken during session',
                    '10 Fully Edited Photos of your choice',
                    'Reel video editing & delivery included',
                    'High-Res delivery via Telegram'
                ],
                'ar' => [
                    'تصوير في ٤ كورنرات (أو استبدال الريل بكورنر رابع)',
                    'عدد صور مفتوح خلال الجلسة',
                    'تعديل ١٠ صور من اختياركن',
                    'تسليم الريل فيديو مع الصور',
                    'تسليم الصور الخام بدقة عالية عبر التيلغرام'
                ],
                'tr' => [
                    '4 Stüdyo Köşesi (veya Reel yerine 4. köşe seçeneği)',
                    'Çekim boyunca sınırsız fotoğraf çekimi',
                    'Seçtiğiniz 10 adet tam düzenlenmiş fotoğraf',
                    'Reel video düzenleme ve teslimat dahil',
                    'Telegram üzerinden yüksek çözünürlüklü teslimat'
                ]
            ],
            'is_featured' => true,
            'sort_order' => 2,
        ]);

        ServicePackage::create([
            'service_id' => $studioService->id,
            'title' => [
                'en' => 'Premium Studio Package (3rd Offer)',
                'ar' => 'العرض الثالث (جلسة فخمة متكاملة)',
                'tr' => 'Premium Stüdyo Paketi (3. Teklif)'
            ],
            'price' => 750000,
            'duration' => [
                'en' => '5 Corners + Moon Light',
                'ar' => '٥ كورنرات مع إضاءة ضو القمر',
                'tr' => '5 Köşe + Ay Işığı Konsepti'
            ],
            'edited_photos_count' => 12,
            'delivery_time' => [
                'en' => '4-5 Days',
                'ar' => '٤ - ٥ أيام لتسليم الصور الخام',
                'tr' => '4-5 Gün'
            ],
            'features' => [
                'en' => [
                    '5 Studio Corners of your choice',
                    'Unlimited Photos taken during session',
                    '12 Fully Edited Photos of your choice',
                    'Reel video editing included',
                    'Moon Light lighting setup 🌒',
                    'Accessories and props included',
                    'High-Res delivery via Telegram'
                ],
                'ar' => [
                    '٥ كورنرات من اختياركن',
                    'عدد صور مفتوح خلال الجلسة',
                    'تعديل ١٢ صورة من اختياركن',
                    'تسليم الريل فيديو',
                    'إضاءة ضو القمر المميزة 🌒',
                    'اكسسوارات الجلسة متوفرة',
                    'تسليم الصور الخام بدقة عالية عبر التيلغرام'
                ],
                'tr' => [
                    'Seçeceğiniz 5 Stüdyo Köşesi',
                    'Çekim boyunca sınırsız fotoğraf çekimi',
                    'Seçtiğiniz 12 adet tam düzenlenmiş fotoğraf',
                    'Reel video düzenleme dahil',
                    'Ay Işığı aydınlatma konsepti 🌒',
                    'Aksesuarlar ve dekorlar dahil',
                    'Telegram üzerinden yüksek çözünürlüklü teslimat'
                ]
            ],
            'sort_order' => 3,
        ]);


        // Service 2: Graduation Sessions
        $gradService = Service::create([
            'title' => [
                'en' => 'Graduation Sessions',
                'ar' => 'جلسات تصوير التخرج',
                'tr' => 'Mezuniyet Çekimleri'
            ],
            'slug' => [
                'en' => 'graduation-sessions',
                'ar' => 'graduation-sessions-ar',
                'tr' => 'mezuniyet-cekimleri'
            ],
            'short_description' => [
                'en' => 'Celebrate your academic achievement with graduation robes, caps, and premium props.',
                'ar' => 'احتفل بإنجازك الأكاديمي مع روب وقبعة التخرج والأكسسوارات الفاخرة للجامعات العامة والخاصة.',
                'tr' => 'Akademik başarınızı mezuniyet cübbeleri, kepleri ve kaliteli dekorlarla kutlayın.'
            ],
            'description' => [
                'en' => 'Graduation packages covering public and private universities in Damascus. Gown and academic cap provided, along with specialized photo book layouts and video promos for the ceremony.',
                'ar' => 'باقات تخرج تغطي كافة الجامعات العامة والخاصة في دمشق. نوفر روب وقبعة التخرج، مع باقات مخصصة تشمل ألبومات وديكورات خاصة أو بروموهات فيديو لحفل التخرج.',
                'tr' => 'Şam\'daki devlet ve özel üniversitelerini kapsayan mezuniyet paketleri. Cübbe ve kep sağlanır, ayrıca mezuniyet töreni için özel albüm tasarımları ve video tanıtımları sunulur.'
            ],
            'starting_price' => 400000,
            'sort_order' => 2,
        ]);
        $this->tryAttachMedia($gradService, 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1200', 'services_gallery');

        // Service 2 Packages
        ServicePackage::create([
            'service_id' => $gradService->id,
            'title' => [
                'en' => 'Damascus Public Universities (Outside Discussion)',
                'ar' => 'الجامعات الحكومية بدمشق (خارج المناقشة)',
                'tr' => 'Şam Devlet Üniversiteleri (Tören Dışı)'
            ],
            'price' => 400000,
            'duration' => [
                'en' => '45 Minutes',
                'ar' => '٤٥ دقيقة تصوير',
                'tr' => '45 Dakika'
            ],
            'edited_photos_count' => 12,
            'delivery_time' => [
                'en' => '4-5 Days',
                'ar' => '٤ - ٥ أيام لتسليم الصور الخام',
                'tr' => '4-5 Gün'
            ],
            'features' => [
                'en' => [
                    'Public universities in Damascus (Outside ceremony/discussion)',
                    'Graduation robe and cap accessories included',
                    '50 to 100 Photos (or unlimited during session)',
                    '12 Fully Edited Photos of your choice',
                    'Optional Flower Swing for 40,000 SYP',
                    'Optional Graduation Boxes for 50,000 SYP (4 colors)'
                ],
                'ar' => [
                    'جميع الجامعات الحكومية بدمشق (خارج المناقشة حصراً)',
                    'روب التخرج والعباية والطاقية وكافة الاكسسوارات متوفرة',
                    'من ٥٠ إلى ١٠٠ صورة تقريباً (أو عدد مفتوح بالجلسة)',
                    'تعديل ١٢ صورة من اختياركن بالكامل',
                    'إمكانية إضافة مرجوحة الورد بسعر ٤٠,٠٠٠ ل.س',
                    'إمكانية إضافة بوكسات التخرج بسعر ٥٠,٠٠٠ ل.س (متوفر ٤ ألوان)'
                ],
                'tr' => [
                    'Şam devlet üniversiteleri (Sadece tören/savunma dışı)',
                    'Mezuniyet cübbesi, kepi ve tüm aksesuarları dahildir',
                    '50 ila 100 Fotoğraf (veya çekim boyu sınırsız)',
                    'Seçtiğiniz 12 adet tam düzenlenmiş fotoğraf',
                    'İsteğe bağlı Çiçek Salıncağı (40.000 SYP)',
                    'İsteğe bağlı Mezuniyet Kutuları (50.000 SYP - 4 renk)'
                ]
            ],
            'sort_order' => 1,
        ]);

        ServicePackage::create([
            'service_id' => $gradService->id,
            'title' => [
                'en' => 'Damascus Public Universities (Inside/Outside Discussion)',
                'ar' => 'الجامعات الحكومية بدمشق (داخل وخارج المناقشة)',
                'tr' => 'Şam Devlet Üniversiteleri (Tören İçi/Dışı)'
            ],
            'price' => 500000,
            'duration' => [
                'en' => '1.5 Hours',
                'ar' => 'ساعة ونصف تصوير',
                'tr' => '1.5 Saat'
            ],
            'edited_photos_count' => 12,
            'delivery_time' => [
                'en' => '4-5 Days',
                'ar' => '٤ - ٥ أيام لتسليم الصور الخام',
                'tr' => '4-5 Gün'
            ],
            'features' => [
                'en' => [
                    'Covers Damascus Mezzeh, Civil Eng & Arch, Sham Univ (Baramkeh)',
                    'Inside and outside discussion/ceremony coverage',
                    '80 to 150 Photos (or unlimited during session)',
                    '12 Fully Edited Photos of your choice',
                    'Video Promo (Short highlight/reel)',
                    'Graduation robe and cap accessories included'
                ],
                'ar' => [
                    'تغطية جامعة دمشق المزة، الهندسة المدنية والعمارة، جامعة الشام (البرامكة حصراً)',
                    'تغطية شاملة للمناقشة والحفلة داخل وخارج القاعة',
                    'من ٨٠ إلى ١٥٠ صورة تقريباً (أو عدد صور مفتوح بالجلسة)',
                    'تعديل ١٢ صورة من اختياركن بالكامل',
                    'تصوير برومو فيديو تخرج مميز',
                    'روب التخرج والعباية والطاقية وكافة الاكسسوارات متوفرة'
                ],
                'tr' => [
                    'Şam Üniv Mezze, İnşaat ve Mimarlık, Şam Üniv (Baramkeh) kapsar',
                    'Tören içi ve tören dışı çekimlerin tamamı',
                    '80 ila 150 Fotoğraf (veya çekim boyu sınırsız)',
                    'Seçtiğiniz 12 adet tam düzenlenmiş fotoğraf',
                    'Kısa Tanıtım Videosu (Promo/Reel)',
                    'Mezuniyet cübbesi, kepi ve tüm aksesuarları dahildir'
                ]
            ],
            'is_featured' => true,
            'sort_order' => 2,
        ]);

        ServicePackage::create([
            'service_id' => $gradService->id,
            'title' => [
                'en' => 'Damascus Private Universities Package',
                'ar' => 'باقة الجامعات الخاصة بدمشق',
                'tr' => 'Şam Özel Üniversiteleri Paketi'
            ],
            'price' => 600000,
            'duration' => [
                'en' => '1.5 Hours',
                'ar' => 'ساعة ونصف تصوير',
                'tr' => '1.5 Saat'
            ],
            'edited_photos_count' => 12,
            'delivery_time' => [
                'en' => '4-5 Days',
                'ar' => '٤ - ٥ أيام لتسليم الصور الخام',
                'tr' => '4-5 Gün'
            ],
            'features' => [
                'en' => [
                    'Covers AIU, SPU, IUST (Inside and outside discussion)',
                    'Graduation robe and cap accessories included',
                    '80 to 150 Photos (or unlimited during session)',
                    '12 Fully Edited Photos of your choice',
                    'Video Promo (Short highlight/reel)',
                    'Optional Flower Swing for 40,000 SYP',
                    'Optional Graduation Boxes for 50,000 SYP'
                ],
                'ar' => [
                    'تغطية جامعات AIU, SPU, IUST (داخل وخارج المناقشة)',
                    'روب التخرج والعباية والطاقية وكافة الاكسسوارات متوفرة',
                    'من ٨٠ إلى ١٥٠ صورة تقريباً (أو عدد مفتوح بالجلسة)',
                    'تعديل ١٢ صورة من اختياركن بالكامل',
                    'تصوير برومو فيديو تخرج مميز',
                    'إمكانية إضافة مرجوحة الورد بسعر ٤٠,٠٠٠ ل.س',
                    'إمكانية إضافة بوكسات التخرج بسعر ٥٠,٠٠٠ ل.س (متوفر ٤ ألوان)'
                ],
                'tr' => [
                    'AIU, SPU, IUST Özel üniversitelerini kapsar (Savunma içi/dışı)',
                    'Mezuniyet cübbesi, kepi ve tüm aksesuarları dahildir',
                    '80 ila 150 Fotoğraf (veya çekim boyu sınırsız)',
                    'Seçtiğiniz 12 adet tam düzenlenmiş fotoğraf',
                    'Kısa Tanıtım Videosu (Promo/Reel)',
                    'İsteğe bağlı Çiçek Salıncağı (40.000 SYP)',
                    'İsteğe bağlı Mezuniyet Kutuları (50.000 SYP)'
                ]
            ],
            'sort_order' => 3,
        ]);


        // Service 3: Couples & Weddings
        $weddingService = Service::create([
            'title' => [
                'en' => 'Couples & Weddings',
                'ar' => 'تصوير الكوبل والعرسان',
                'tr' => 'Çiftler ve Düğün Çekimleri'
            ],
            'slug' => [
                'en' => 'wedding-and-couples',
                'ar' => 'wedding-and-couples-ar',
                'tr' => 'ciftler-ve-dugun'
            ],
            'short_description' => [
                'en' => 'Cinematic outdoor photography for couples, engagements, and weddings with premium lighting.',
                'ar' => 'تصوير خارجي سينمائي للكوبلز والخطوبة والأعراس مع إضاءة ليلية ونهارية احترافية.',
                'tr' => 'Profesyonel aydınlatma ile çiftler, nişanlar ve düğünler için sinematik dış mekan fotoğrafçılığı.'
            ],
            'description' => [
                'en' => 'Document your love story under beautiful natural light or premium evening lighting setups. All raw photos are delivered in high resolution, along with professional skin retouching and color grading.',
                'ar' => 'وثق قصة حبك تحت الضوء الطبيعي الخلاب أو إضاءة المساء الرومانسية. نسلم جميع الصور الخام بدقة عالية ونقوم بتعديل احترافي للبشرة والألوان.',
                'tr' => 'Aşk hikayenizi güzel doğal ışık altında veya kaliteli akşam aydınlatma konseptleriyle belgeleyin. Tüm ham fotoğraflar yüksek çözünürlükte teslim edilir, ayrıca profesyonel cilt rötuşlama ve renk derecelendirmesi yapılır.'
            ],
            'starting_price' => 600000,
            'sort_order' => 3,
        ]);
        $this->tryAttachMedia($weddingService, 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?q=80&w=1200', 'services_gallery');

        // Service 3 Packages
        ServicePackage::create([
            'service_id' => $weddingService->id,
            'title' => [
                'en' => 'Daytime Outdoor Session',
                'ar' => 'جلسة تصوير خارجي نهاري',
                'tr' => 'Gündüz Dış Mekan Çekimi'
            ],
            'price' => 600000,
            'duration' => [
                'en' => '1 Hour Session',
                'ar' => 'ساعة كاملة تصوير',
                'tr' => '1 Saat'
            ],
            'edited_photos_count' => 20,
            'delivery_time' => [
                'en' => '4-5 Days',
                'ar' => '٤ - ٥ أيام لتسليم الصور الخام',
                'tr' => '4-5 Gün'
            ],
            'features' => [
                'en' => [
                    'Outdoor daytime shooting locations',
                    'Unlimited Photos taken during session',
                    '20 Fully Edited Photos (skin, color, adjustments)',
                    'High-Res delivery via Telegram',
                    '12,000 SYP for each additional edited photo'
                ],
                'ar' => [
                    'تصوير خارجي نهاري في مواقع مميزة',
                    'عدد صور مفتوح خلال الجلسة',
                    'تعديل ٢٠ صورة بالكامل (بشرة، ألوان، إضافات)',
                    'تسليم الصور الخام بدقة عالية عبر التيلغرام',
                    'تكلفة تعديل أي صورة إضافية ١٢,٠٠٠ ل.س'
                ],
                'tr' => [
                    'Dış mekan gündüz çekimi',
                    'Çekim boyunca sınırsız fotoğraf çekimi',
                    '20 adet tam düzenlenmiş fotoğraf (cilt, renk, düzeltmeler)',
                    'Telegram üzerinden yüksek çözünürlüklü teslimat',
                    'Her ek düzenlenen fotoğraf için 12.000 SYP'
                ]
            ],
            'sort_order' => 1,
        ]);

        ServicePackage::create([
            'service_id' => $weddingService->id,
            'title' => [
                'en' => 'Evening Lighting Session',
                'ar' => 'جلسة تصوير مع الإضاءة الليلية',
                'tr' => 'Işıklandırmalı Gece Çekimi'
            ],
            'price' => 750000,
            'duration' => [
                'en' => '1 Hour Session',
                'ar' => 'ساعة كاملة تصوير',
                'tr' => '1 Saat'
            ],
            'edited_photos_count' => 20,
            'delivery_time' => [
                'en' => '4-5 Days',
                'ar' => '٤ - ٥ أيام لتسليم الصور الخام',
                'tr' => '4-5 Gün'
            ],
            'features' => [
                'en' => [
                    'Outdoor session with creative professional night lighting',
                    'Unlimited Photos taken during session',
                    '20 Fully Edited Photos (skin, color, adjustments)',
                    'High-Res delivery via Telegram',
                    '12,000 SYP for each additional edited photo'
                ],
                'ar' => [
                    'تصوير خارجي مع إضاءة ليلية وسينمائية احترافية',
                    'عدد صور مفتوح خلال الجلسة',
                    'تعديل ٢٠ صورة بالكامل (بشرة، ألوان، إضافات)',
                    'تسليم الصور الخام بدقة عالية عبر التيلغرام',
                    'تكلفة تعديل أي صورة إضافية ١٢,٠٠٠ ل.س'
                ],
                'tr' => [
                    'Yaratıcı profesyonel gece ışıklandırmasıyla dış mekan çekimi',
                    'Çekim boyunca sınırsız fotoğraf çekimi',
                    '20 adet tam düzenlenmiş fotoğraf (cilt, renk, düzeltmeler)',
                    'Telegram üzerinden yüksek çözünürlüklü teslimat',
                    'Her ek düzenlenen fotoğraf için 12.000 SYP'
                ]
            ],
            'is_featured' => true,
            'sort_order' => 2,
        ]);


        // Service 4: Product Photography
        $productService = Service::create([
            'title' => [
                'en' => 'Product Photography',
                'ar' => 'تصوير المنتجات والدعاية',
                'tr' => 'Ürün Fotoğrafçılığı'
            ],
            'slug' => [
                'en' => 'product-photography',
                'ar' => 'product-photography-ar',
                'tr' => 'urun-fotografciligi'
            ],
            'short_description' => [
                'en' => 'Professional advertising and product photography for local brands and e-commerce.',
                'ar' => 'تصوير دعائي وتجاري احترافي للمنتجات والعلامات التجارية لزيادة مبيعاتك وتواجدك الرقمي.',
                'tr' => 'Yerel markalar ve e-ticaret siteleri için profesyonel reklam ve ürün fotoğrafçılığı.'
            ],
            'description' => [
                'en' => 'High-quality studio or location-based product photography. Includes clean lighting, high resolution, and detailed editing for catalogs, social media, and digital advertisements.',
                'ar' => 'تصوير منتجات عالي الجودة في الاستوديو أو في الموقع. يشمل إضاءة نظيفة ودقة ممتازة وتعديلاً دقيقاً ومناسباً للكتالوجات ومواقع التواصل الإعلاني.',
                'tr' => 'Yüksek kaliteli stüdyo veya mekan bazlı ürün fotoğrafçılığı. Kataloglar, sosyal medya ve dijital reklamlar için temiz aydınlatma, yüksek çözünürlük ve ayrıntılı düzenleme içerir.'
            ],
            'starting_price' => 55000,
            'sort_order' => 4,
        ]);
        $this->tryAttachMedia($productService, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?q=80&w=1200', 'services_gallery');

        // Service 4 Packages
        ServicePackage::create([
            'service_id' => $productService->id,
            'title' => [
                'en' => 'Per-Item Package',
                'ar' => 'تصوير بالقطعة للمنتجات',
                'tr' => 'Ürün Başına Paket'
            ],
            'price' => 55000,
            'duration' => [
                'en' => 'Per Product Item',
                'ar' => 'لكل قطعة منتج',
                'tr' => 'Ürün Başına'
            ],
            'edited_photos_count' => 3,
            'delivery_time' => [
                'en' => '4-5 Days',
                'ar' => '٤ - ٥ أيام لتسليم الصور',
                'tr' => '4-5 Gün'
            ],
            'features' => [
                'en' => [
                    'Professional lighting & background setup',
                    '2 to 3 fully edited photos per product item',
                    'High-resolution files delivered via Telegram'
                ],
                'ar' => [
                    'إعدادات إضاءة وخلفية احترافية للمنتج',
                    'تعديل صورتين أو ٣ صور لكل قطعة حسب الطلب',
                    'تسليم الصور بجودة عالية عبر التيلغرام'
                ],
                'tr' => [
                    'Profesyonel aydınlatma ve arka plan kurulumu',
                    'Ürün başına talebe göre 2 ila 3 adet düzenlenmiş fotoğraf',
                    'Telegram üzerinden yüksek çözünürlüklü dosya teslimatı'
                ]
            ],
            'sort_order' => 1,
        ]);


        // Service 5: Photo Books / Albums
        $bookService = Service::create([
            'title' => [
                'en' => 'Luxury Photo Books',
                'ar' => 'دفاتر وألبومات الصور الفاخرة',
                'tr' => 'Lüks Fotoğraf Kitapları'
            ],
            'slug' => [
                'en' => 'photo-books',
                'ar' => 'photo-books-ar',
                'tr' => 'fotograf-kitaplari'
            ],
            'short_description' => [
                'en' => 'Premium printed photo albums with personalized design layouts for weddings and graduations.',
                'ar' => 'ألبومات ودفاتر صور مطبوعة فاخرة بتصاميم مخصصة لتوثيق حفلات التخرج والأعراس والخطوبة.',
                'tr' => 'Düğünler ve mezuniyetler için kişiselleştirilmiş tasarımlara sahip birinci sınıf basılı fotoğraf albümleri.'
            ],
            'description' => [
                'en' => 'Preserve your photoshoot memories in physical high-quality albums. Available in multiple cover and page dimensions with custom cover design featuring names, graduation dates, or wedding details.',
                'ar' => 'احفظ ذكرياتك وجلسات تصويرك في ألبومات ودفاتر صور مطبوعة ذات جودة عالية. متوفرة بأحجام مختلفة وغلاف مخصص باسم المتخرج/العروسين وتاريخ المناسبة.',
                'tr' => 'Çekim anılarınızı fiziksel, yüksek kaliteli albümlerde saklayın. İsimler, mezuniyet tarihleri veya düğün ayrıntılarını içeren özel kapak tasarımlarıyla birden fazla kapak ve sayfa boyutunda mevcuttur.'
            ],
            'starting_price' => 200000,
            'sort_order' => 5,
        ]);
        $this->tryAttachMedia($bookService, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=1200', 'services_gallery');

        // Service 5 Packages
        ServicePackage::create([
            'service_id' => $bookService->id,
            'title' => [
                'en' => 'Small Photo Book',
                'ar' => 'الدفتر الصغير المطبوع',
                'tr' => 'Küçük Fotoğraf Kitabı'
            ],
            'price' => 200000,
            'duration' => [
                'en' => '20 x 30 cm Cover',
                'ar' => 'غلاف مقاس ٢٠ × ٣٠ سم',
                'tr' => '20 x 30 cm Kapak'
            ],
            'edited_photos_count' => 15,
            'delivery_time' => [
                'en' => '7-10 Days',
                'ar' => '٧ - ١٠ أيام للطباعة والتسليم',
                'tr' => '7-10 Gün'
            ],
            'features' => [
                'en' => [
                    'Cover size: 20 x 30 cm',
                    'Single page size: 15 x 20 cm',
                    'Includes 10 to 15 high-quality printed photos',
                    'Custom layout and photo placement design'
                ],
                'ar' => [
                    'مقاس الغلاف: ٢٠ × ٣٠ سم',
                    'مقاس الصفحة الواحدة: ١٥ × ٢٠ سم',
                    'يتسع لعدد صور مطبوعة من ١٠ إلى ١٥ صورة',
                    'ديزاين وتصميم مخصص لترتيب الصور بالداخل'
                ],
                'tr' => [
                    'Kapak boyutu: 20 x 30 cm',
                    'Tek sayfa boyutu: 15 x 20 cm',
                    '10 ila 15 adet yüksek kaliteli basılmış fotoğraf içerir',
                    'Özel düzen ve fotoğraf yerleştirme tasarımı'
                ]
            ],
            'sort_order' => 1,
        ]);

        ServicePackage::create([
            'service_id' => $bookService->id,
            'title' => [
                'en' => 'Medium Photo Book',
                'ar' => 'الدفتر المتوسط المطبوع',
                'tr' => 'Orta Fotoğraf Kitabı'
            ],
            'price' => 400000,
            'duration' => [
                'en' => '30 x 40 cm Cover',
                'ar' => 'غلاف مقاس ٣٠ × ٤٠ سم',
                'tr' => '30 x 40 cm Kapak'
            ],
            'edited_photos_count' => 20,
            'delivery_time' => [
                'en' => '7-10 Days',
                'ar' => '٧ - ١٠ أيام للطباعة والتسليم',
                'tr' => '7-10 Gün'
            ],
            'features' => [
                'en' => [
                    'Cover size: 30 x 40 cm',
                    'Includes 15 to 20 high-quality printed photos',
                    'Custom cover text (Name, university, or wedding date)',
                    'Premium thick paper and cover binding'
                ],
                'ar' => [
                    'مقاس الغلاف: ٣٠ × ٤٠ سم',
                    'يتسع لعدد صور مطبوعة من ١٥ إلى ٢٠ صورة',
                    'كتابة وتصميم مخصص للغلاف (اسم المتخرج، الجامعة، أو التاريخ)',
                    'ورق سميك وتجليد فاخر وعالي الجودة للدفتر'
                ],
                'tr' => [
                    'Kapak boyutu: 30 x 40 cm',
                    '15 ila 20 adet yüksek kaliteli basılmış fotoğraf içerir',
                    'Özel kapak metni (İsim, üniversite veya düğün tarihi)',
                    'Birinci sınıf kalın kağıt ve kapak ciltleme'
                ]
            ],
            'sort_order' => 2,
        ]);

        ServicePackage::create([
            'service_id' => $bookService->id,
            'title' => [
                'en' => 'Large Luxury Photo Book',
                'ar' => 'الدفتر الكبير الفاخر المطبوع',
                'tr' => 'Büyük Lüks Fotoğraf Kitabı'
            ],
            'price' => 555000,
            'duration' => [
                'en' => '30 x 60 cm Cover',
                'ar' => 'غلاف مقاس ٣٠ × ٦٠ سم',
                'tr' => '30 x 60 cm Kapak'
            ],
            'edited_photos_count' => 25,
            'delivery_time' => [
                'en' => '7-10 Days',
                'ar' => '٧ - ١٠ أيام للطباعة والتسليم',
                'tr' => '7-10 Gün'
            ],
            'features' => [
                'en' => [
                    'Cover size: 30 x 60 cm',
                    'Includes 15 to 25 high-quality printed photos',
                    'Custom name design (Graduate university/ceremony details or couple wedding details) 🎓👰🏻‍♀🤵🏻‍♂',
                    'Luxury leather/linen binding cover options',
                    'Highest print resolution and color preservation'
                ],
                'ar' => [
                    'مقاس الغلاف: ٣٠ × ٦٠ سم',
                    'يتسع لعدد صور مطبوعة من ١٥ إلى ٢٥ صورة',
                    'مع ديزاين مخصص باسم المتخرج/المتخرجة وتفاصيل الجامعة 🎓 أو العروسين وتفاصيل الزفاف 👰🏻‍♀🤵🏻‍♂',
                    'تجليد جلدي أو كتاني فاخر للغلاف مع لمسة ممتازة',
                    'أعلى دقة طباعة وثبات ممتاز للألوان على المدى البعيد'
                ],
                'tr' => [
                    'Kapak boyutu: 30 x 60 cm',
                    '15 ila 25 adet yüksek kaliteli basılmış fotoğraf içerir',
                    'Özel isim tasarımı (Mezuniyet ayrıntıları veya çiftin düğün ayrıntıları) 🎓👰🏻🤵🏻',
                    'Lüks deri/keten ciltleme kapak seçenekleri',
                    'En yüksek baskı çözünürlüğü ve renk koruması'
                ]
            ],
            'is_featured' => true,
            'sort_order' => 3,
        ]);


        // Seed FAQs
        Faq::create([
            'service_id' => $gradService->id,
            'question' => [
                'en' => 'What is the policy for photo selection and editing?',
                'ar' => 'ما هي سياسة اختيار الصور وتعديلها؟',
                'tr' => 'Fotoğraf seçimi ve düzenleme politikası nedir?'
            ],
            'answer' => [
                'en' => 'All raw photos are sent 4-5 days after the session via Telegram documents. You have one month to select the photos you want us to edit. After one month, the session is archived and we cannot process edits.',
                'ar' => 'يتم إرسال كافة الصور بعد ٤ أو ٥ أيام بدون تعديل عبر تيليغرام كملفات بدقة عالية، ويتم اختيار صور التعديل من قبل الزبون خلال مدة أقصاها شهر واحد فقط، ونعتذر عن التعديل بعدها بسبب أرشفة الجلسات.',
                'tr' => 'Tüm ham fotoğraflar, çekimden 4-5 gün sonra Telegram üzerinden gönderilir. Düzenlenmesini istediğiniz fotoğrafları seçmek için bir ayınız vardır. Bir ay sonra çekim arşivlenir ve düzenleme yapamayız.'
            ],
            'sort_order' => 1,
        ]);

        Faq::create([
            'service_id' => $studioService->id,
            'question' => [
                'en' => 'Are raw video footages sent to clients?',
                'ar' => 'هل يتم إرسال المواد الخام للفيديو للزبائن؟',
                'tr' => 'Ham video görüntüleri müşterilere gönderiliyor mu?'
            ],
            'answer' => [
                'en' => 'No, raw video materials and raw footages are not shared. We only deliver the finalized edited promo or reel.',
                'ar' => 'المواد الخام للفيديو لا يتم إرسالها للزبائن. نقوم بتسليم الريل أو البرومو النهائي بعد التعديل والمونتاج.',
                'tr' => 'Hayır, ham video materyalleri paylaşılmaz. Yalnızca düzenlenmiş nihai tanıtım videosunu veya reeli teslim ediyoruz.'
            ],
            'sort_order' => 2,
        ]);

        // Seed Testimonials
        Testimonial::create([
            'client_name' => [
                'en' => 'Judy Dakkak',
                'ar' => 'جودي دقاق',
                'tr' => 'Judy Dakkak'
            ],
            'text' => [
                'en' => 'Everyone who sees my photos tells me the photographer is an absolute artist! The poses, angles, and lighting are so beautiful, even before editing! I am so lucky I did my photoshoot with you.',
                'ar' => 'كل ما حدا يشوف صوري بيقولولي فنانة يلي مصورتك! الحركات والزوايا والاضاءة وحتى بدون تعديل رايقين عنجد. الحمد الله انك انت يلي صورتيني يخليلي المبدع 😍',
                'tr' => 'Fotoğraflarımı her gören bana fotoğrafçının tam bir sanatçı olduğunu söylüyor! Duruşlar, açılar ve ışık düzenlemeden önce bile harika! İyi ki çekimimi seninle yapmışım.'
            ],
            'rating' => 5,
            'service_id' => $studioService->id,
        ]);

        Testimonial::create([
            'client_name' => [
                'en' => 'Sham Kattan',
                'ar' => 'شام قطان',
                'tr' => 'Sham Kattan'
            ],
            'text' => [
                'en' => 'I just received the photos, and they are literally breathtaking even without any edits! Absolute artist, thank you so much and may God bless your hands.',
                'ar' => 'أنا استلمت الصور وحرفياً بجننوا حتى بدون تعديل! عنجد فنانة يسلم ايديكي يارب ويعطيكي ألف ألف عافية ❤❤❤',
                'tr' => 'Fotoğrafları az önce aldım ve düzenleme olmadan bile kelimenin tam anlamıyla nefes kesici! Gerçek bir sanatçısın, ellerine sağlık, çok teşekkür ederim.'
            ],
            'rating' => 5,
            'service_id' => $gradService->id,
        ]);

        Testimonial::create([
            'client_name' => [
                'en' => 'Aya Alaynia',
                'ar' => 'آية العينية',
                'tr' => 'Aya Alaynia'
            ],
            'text' => [
                'en' => 'The photos are absolutely mind-blowing! The lighting, colors, and everything is perfect. You made me so happy. It was completed in a short time, in two locations, with amazing treatment.',
                'ar' => 'الصور بتاخذ العقل بتجنن عنجد! كلهن والإضاءة وكلشي حلو كتير فرحتيني والله. بوقت قصير ومكانين وتعامل بجنن ومتل ما بدي وأحلى بكتير. الله يرزقك يارب بتستاهلي كل خير 😍🥰',
                'tr' => 'Fotoğraflar kesinlikle akıl almaz! Işık, renkler ve her şey mükemmel. Beni çok mutlu ettin. Kısa sürede, iki farklı mekanda ve harika bir ilgiyle tamamlandı. Hak ettiğin her güzel şeyi yaşaman dileğiyle.'
            ],
            'rating' => 5,
            'service_id' => $weddingService->id,
        ]);


        // Seed Gallery Items with beautiful images
        $gallery1 = GalleryItem::create([
            'service_id' => $weddingService->id,
            'title' => [
                'en' => 'Damascus Outdoor Wedding Shoot',
                'ar' => 'جلسة زفاف خارجية في دمشق',
                'tr' => 'Şam Dış Mekan Düğün Çekimi'
            ],
            'slug' => [
                'en' => 'damascus-wedding-outdoor',
                'ar' => 'damascus-wedding-outdoor-ar',
                'tr' => 'sam-dugun-dis-mekan'
            ],
            'location' => [
                'en' => 'Damascus, Syria',
                'ar' => 'دمشق، سوريا',
                'tr' => 'Şam, Suriye'
            ],
            'is_featured' => true,
            'is_active' => true,
        ]);
        $this->tryAttachMedia($gallery1, 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?q=80&w=1200', 'gallery_items_images');

        $gallery2 = GalleryItem::create([
            'service_id' => $gradService->id,
            'title' => [
                'en' => 'Damascus University Graduation Ceremony',
                'ar' => 'حفل تخرج جامعة دمشق',
                'tr' => 'Şam Üniversitesi Mezuniyet Töreni'
            ],
            'slug' => [
                'en' => 'damascus-university-graduation',
                'ar' => 'damascus-university-graduation-ar',
                'tr' => 'sam-universitesi-mezuniyet'
            ],
            'location' => [
                'en' => 'Damascus University',
                'ar' => 'جامعة دمشق',
                'tr' => 'Şam Üniversitesi'
            ],
            'is_featured' => true,
            'is_active' => true,
        ]);
        $this->tryAttachMedia($gallery2, 'https://images.unsplash.com/photo-1607013407627-6ee814329547?q=80&w=1200', 'gallery_items_images');

        $gallery3 = GalleryItem::create([
            'service_id' => $studioService->id,
            'title' => [
                'en' => 'Creative Studio Portrait Session',
                'ar' => 'جلسة بورتريه استوديو إبداعية',
                'tr' => 'Yaratıcı Stüdyo Portre Çekimi'
            ],
            'slug' => [
                'en' => 'creative-studio-portrait',
                'ar' => 'creative-studio-portrait-ar',
                'tr' => 'yaratici-studyo-portre'
            ],
            'location' => [
                'en' => 'Damascus Studio',
                'ar' => 'استوديو دمشق',
                'tr' => 'Şam Stüdyosu'
            ],
            'is_featured' => true,
            'is_active' => true,
        ]);
        $this->tryAttachMedia($gallery3, 'https://images.unsplash.com/photo-1532712938310-34cb3982ef74?q=80&w=1200', 'gallery_items_images');
    }
}
