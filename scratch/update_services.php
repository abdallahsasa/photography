// Wipe existing services and packages
\App\Models\ServicePackage::query()->delete();
\App\Models\Service::query()->delete();

$services = [
    [
        'title' => ['ar' => 'جلسات التخرج', 'en' => 'Graduation Sessions'],
        'slug' => ['ar' => 'graduation-sessions', 'en' => 'graduation-sessions'],
        'short_description' => ['ar' => 'جلسات تصوير التخرج في الجامعات الحكومية والخاصة', 'en' => 'Graduation photography sessions for public and private universities'],
        'description' => ['ar' => 'جلسات تصوير التخرج في الجامعات الحكومية والخاصة', 'en' => 'Graduation photography sessions for public and private universities'],
        'starting_price' => '400000',
        'is_active' => true,
        'packages' => [
            [
                'title' => ['ar' => 'جلسة خارج المناقشة — جامعات دمشق', 'en' => 'Outside Discussion - Damascus Universities'],
                'price' => '400000',
                'duration' => ['ar' => 'حوالي 45 دقيقة', 'en' => '~45 mins'],
                'edited_photos_count' => 12,
                'features' => [
                    'ar' => [
                        'التصوير خارج المناقشة فقط',
                        'عدد الصور: من 50 إلى 100 صورة تقريباً، أو عدد مفتوح خلال الجلسة',
                        'تسليم 12 صورة معدلة',
                        'تشمل إكسسوارات وعباية التخرج',
                        'ريل اختياري: 250,000 ل.س',
                        'استئجار بوكس التخرج: 50,000 ل.س',
                    ],
                    'en' => [
                        'Photography outside discussion only',
                        'Photos: 50-100 approx, or unlimited during session',
                        '12 edited photos delivery',
                        'Includes accessories and graduation gown',
                        'Optional Reel: 250,000 SYP',
                        'Graduation box rent: 50,000 SYP'
                    ]
                ],
            ],
            [
                'title' => ['ar' => 'جلسة داخل وخارج المناقشة — جامعات دمشق', 'en' => 'Inside & Outside Discussion - Damascus Universities'],
                'price' => '500000',
                'duration' => ['ar' => 'حوالي ساعة ونصف', 'en' => '~1.5 hours'],
                'edited_photos_count' => 12,
                'features' => [
                    'ar' => [
                        'التصوير داخل المناقشة وخارجها',
                        'عدد الصور: من 80 إلى 150 صورة تقريباً، أو عدد مفتوح خلال الجلسة',
                        'تسليم جميع الصور بدقة عالية عبر Telegram',
                        'تسليم 12 صورة معدلة',
                        'تشمل إكسسوارات وعباية التخرج',
                        'تتوفر بوكسات تخرج بأربعة ألوان: 50,000 ل.س',
                        'ريل اختياري: 250,000 ل.س',
                        'فيديو برومو اختياري: 350,000 ل.س'
                    ],
                    'en' => [
                        'Photography inside and outside',
                        'Photos: 80-150 approx, or unlimited',
                        'All high-res photos via Telegram',
                        '12 edited photos',
                        'Includes accessories and gown',
                        'Available graduation boxes in 4 colors: 50,000 SYP',
                        'Optional Reel: 250,000 SYP',
                        'Optional Promo Video: 350,000 SYP'
                    ]
                ],
            ],
            [
                'title' => ['ar' => 'جلسة الجامعات الخاصة', 'en' => 'Private Universities Session'],
                'price' => '600000',
                'duration' => ['ar' => 'حوالي ساعتين', 'en' => '~2 hours'],
                'edited_photos_count' => 12,
                'features' => [
                    'ar' => [
                        'الجامعات المتاحة: AIU, SPU, IUST',
                        'التصوير داخل المناقشة وخارجها',
                        'عدد الصور: من 80 إلى 150 صورة تقريباً، أو عدد مفتوح خلال الجلسة',
                        'تسليم جميع الصور بدقة عالية عبر Telegram',
                        'تسليم 12 صورة معدلة',
                        'تشمل إكسسوارات وعباية التخرج',
                        'تتوفر بوكسات تخرج بأربعة ألوان: 50,000 ل.س',
                        'ريل اختياري: 250,000 ل.س',
                        'فيديو برومو اختياري: 350,000 ل.س'
                    ],
                    'en' => [
                        'Available Universities: AIU, SPU, IUST',
                        'Photography inside and outside',
                        'Photos: 80-150 approx, or unlimited',
                        'All high-res photos via Telegram',
                        '12 edited photos',
                        'Includes accessories and gown',
                        'Available graduation boxes in 4 colors: 50,000 SYP',
                        'Optional Reel: 250,000 SYP',
                        'Optional Promo Video: 350,000 SYP'
                    ]
                ],
            ]
        ]
    ],
    [
        'title' => ['ar' => 'جلسات التصوير بالكورنرات', 'en' => 'Corner Photography Sessions'],
        'slug' => ['ar' => 'corner-sessions', 'en' => 'corner-sessions'],
        'short_description' => ['ar' => 'جلسات التصوير ضمن الكورنرات المميزة', 'en' => 'Photography sessions in unique corners'],
        'description' => ['ar' => 'جلسات التصوير ضمن الكورنرات المميزة', 'en' => 'Photography sessions in unique corners'],
        'starting_price' => '600000',
        'is_active' => true,
        'packages' => [
            [
                'title' => ['ar' => 'العرض الأول', 'en' => 'First Offer'],
                'price' => '600000',
                'edited_photos_count' => 10,
                'features' => [
                    'ar' => [
                        'التصوير ضمن 3 كورنرات',
                        'عدد صور مفتوح',
                        'تعديل 10 صور من اختياركم'
                    ],
                    'en' => [
                        'Photography in 3 corners',
                        'Unlimited photos',
                        'Edit 10 photos of choice'
                    ]
                ],
            ],
            [
                'title' => ['ar' => 'العرض الثاني', 'en' => 'Second Offer'],
                'price' => '700000',
                'edited_photos_count' => 10,
                'features' => [
                    'ar' => [
                        'التصوير ضمن 4 كورنرات مع ريل',
                        'عدد صور مفتوح',
                        'تعديل 10 صور من اختياركم',
                        'تسليم ريل احترافي'
                    ],
                    'en' => [
                        'Photography in 4 corners with reel',
                        'Unlimited photos',
                        'Edit 10 photos of choice',
                        'Professional Reel delivery'
                    ]
                ],
            ],
            [
                'title' => ['ar' => 'العرض الثالث', 'en' => 'Third Offer'],
                'price' => '800000',
                'edited_photos_count' => 12,
                'features' => [
                    'ar' => [
                        'التصوير ضمن 5 كورنرات من اختياركم',
                        'ريل احترافي',
                        'إكسسوارات تصوير',
                        'إضاءة ضوء القمر',
                        'عدد صور مفتوح',
                        'تعديل 12 صورة من اختياركم'
                    ],
                    'en' => [
                        'Photography in 5 corners of choice',
                        'Professional Reel',
                        'Photography accessories',
                        'Moonlight lighting',
                        'Unlimited photos',
                        'Edit 12 photos of choice'
                    ]
                ],
            ]
        ]
    ],
    [
        'title' => ['ar' => 'دفاتر الصور Photo Books', 'en' => 'Photo Books'],
        'slug' => ['ar' => 'photo-books', 'en' => 'photo-books'],
        'short_description' => ['ar' => 'دفاتر صور بتصاميم مخصصة لتوثيق اللحظات', 'en' => 'Custom designed photo books to document moments'],
        'description' => ['ar' => 'يمكن طلب دفتر الصور لتوثيق أي نوع من جلسات التصوير.', 'en' => 'Photo books can be ordered to document any type of photography session.'],
        'starting_price' => '200000',
        'is_active' => true,
        'packages' => [
            [
                'title' => ['ar' => 'الدفتر الصغير', 'en' => 'Small Book'],
                'price' => '200000',
                'features' => [
                    'ar' => [
                        'مقاس الغلاف: 20 × 30 سم',
                        'مقاس الصفحة الواحدة: 15 × 20 سم',
                        'عدد الصور: من 10 إلى 15 صورة'
                    ],
                    'en' => [
                        'Cover Size: 20x30 cm',
                        'Page Size: 15x20 cm',
                        'Photos: 10-15'
                    ]
                ]
            ],
            [
                'title' => ['ar' => 'الدفتر المتوسط', 'en' => 'Medium Book'],
                'price' => '400000',
                'features' => [
                    'ar' => [
                        'مقاس الغلاف: 30 × 40 سم',
                        'عدد الصور: من 15 إلى 20 صورة'
                    ],
                    'en' => [
                        'Cover Size: 30x40 cm',
                        'Photos: 15-20'
                    ]
                ]
            ],
            [
                'title' => ['ar' => 'الدفتر الكبير', 'en' => 'Large Book'],
                'price' => '550000',
                'features' => [
                    'ar' => [
                        'مقاس الغلاف: 30 × 60 سم',
                        'عدد الصور: من 15 إلى 25 صورة',
                        'يشمل الدفتر تصميماً مخصصاً يتضمن: اسم المتخرج أو المتخرجة، وتاريخ التخرج واسم الجامعة، أو اسم العروس والعريس وتاريخ الخطوبة أو الزواج'
                    ],
                    'en' => [
                        'Cover Size: 30x60 cm',
                        'Photos: 15-25',
                        'Includes custom design with names, dates, and event details.'
                    ]
                ]
            ]
        ]
    ],
    [
        'title' => ['ar' => 'جلسات الكوبل والعرسان', 'en' => 'Couples and Weddings Sessions'],
        'slug' => ['ar' => 'couples-weddings', 'en' => 'couples-weddings'],
        'short_description' => ['ar' => 'جلسات تصوير خاصة للكوبلز والعرسان', 'en' => 'Special photography sessions for couples and weddings'],
        'description' => ['ar' => 'جلسات تصوير خاصة للكوبلز والعرسان', 'en' => 'Special photography sessions for couples and weddings'],
        'starting_price' => '600000',
        'is_active' => true,
        'packages' => [
            [
                'title' => ['ar' => 'الجلسة الأساسية', 'en' => 'Basic Session'],
                'price' => '600000',
                'duration' => ['ar' => 'حوالي ساعة', 'en' => '~1 hour'],
                'edited_photos_count' => 20,
                'features' => [
                    'ar' => [
                        'عدد صور مفتوح خلال الجلسة',
                        'تسليم جميع الصور بدقة عالية عبر Telegram خلال 4–5 أيام',
                        'تعديل كامل لـ 20 صورة: البشرة، الألوان والإضافات',
                        'يتم اختيار صور التعديل بعد استلام الصور',
                        'تعديل كل صورة إضافية: 12,000 ل.س',
                        'ريل اختياري: 300,000 ل.س',
                        'فيديو برومو اختياري: 500,000 ل.س'
                    ],
                    'en' => [
                        'Unlimited photos during session',
                        'High-res delivery via Telegram in 4-5 days',
                        'Full edit of 20 photos: skin, colors, additions',
                        'Photo selection after delivery',
                        'Extra edited photo: 12,000 SYP',
                        'Optional Reel: 300,000 SYP',
                        'Optional Promo Video: 500,000 SYP'
                    ]
                ]
            ],
            [
                'title' => ['ar' => 'جلسة مع إضاءة خاصة', 'en' => 'Session with Special Lighting'],
                'price' => '750000',
                'duration' => ['ar' => 'حوالي ساعة', 'en' => '~1 hour'],
                'edited_photos_count' => 20,
                'features' => [
                    'ar' => [
                        'جلسة تصوير مع تجهيزات إضاءة خاصة',
                        'عدد صور مفتوح خلال الجلسة',
                        'تسليم جميع الصور بدقة عالية عبر Telegram خلال 4–5 أيام',
                        'تعديل كامل لـ 20 صورة: البشرة، الألوان والإضافات',
                        'يتم اختيار صور التعديل بعد استلام الصور',
                        'تعديل كل صورة إضافية: 12,000 ل.س',
                        'ريل اختياري: 300,000 ل.س',
                        'فيديو برومو اختياري: 600,000 ل.س'
                    ],
                    'en' => [
                        'Photography session with special lighting setup',
                        'Unlimited photos during session',
                        'High-res delivery via Telegram in 4-5 days',
                        'Full edit of 20 photos: skin, colors, additions',
                        'Photo selection after delivery',
                        'Extra edited photo: 12,000 SYP',
                        'Optional Reel: 300,000 SYP',
                        'Optional Promo Video: 600,000 SYP'
                    ]
                ]
            ]
        ]
    ],
    [
        'title' => ['ar' => 'تصوير حفلات الخطوبة في المنزل', 'en' => 'Home Engagement Parties'],
        'slug' => ['ar' => 'home-engagement', 'en' => 'home-engagement'],
        'short_description' => ['ar' => 'تصوير متكامل لحفلات الخطوبة في المنزل', 'en' => 'Full photography for engagement parties at home'],
        'description' => ['ar' => 'تصوير متكامل لحفلات الخطوبة في المنزل', 'en' => 'Full photography for engagement parties at home'],
        'starting_price' => '3000000',
        'is_active' => true,
        'packages' => [
            [
                'title' => ['ar' => 'العرض الشامل', 'en' => 'Comprehensive Offer'],
                'price' => '3000000',
                'edited_photos_count' => 15,
                'features' => [
                    'ar' => [
                        'تصوير فوتوغرافي للحفلة',
                        'فيديو برومو',
                        'ريل احترافي',
                        'تسليم جميع الصور بدقة عالية عبر Telegram خلال أسبوع',
                        'تعديل 15 صورة من اختياركم',
                        'تسليم فيديو البرومو خلال أسبوعين، وفقاً لضغط العمل (لا يتم تسليم ملفات الفيديو الخام)'
                    ],
                    'en' => [
                        'Photography for the party',
                        'Promo video',
                        'Professional Reel',
                        'High-res delivery via Telegram in 1 week',
                        'Edit 15 photos of choice',
                        'Promo video delivery in 2 weeks (Raw files not delivered)'
                    ]
                ]
            ]
        ]
    ],
    [
        'title' => ['ar' => 'تصوير حفلات الخطوبة والأعراس في الصالات', 'en' => 'Engagement & Weddings in Halls'],
        'slug' => ['ar' => 'hall-weddings', 'en' => 'hall-weddings'],
        'short_description' => ['ar' => 'تصوير احترافي لحفلات الزفاف والخطوبة في الصالات', 'en' => 'Professional photography for weddings and engagements in halls'],
        'description' => ['ar' => 'تصوير احترافي لحفلات الزفاف والخطوبة في الصالات', 'en' => 'Professional photography for weddings and engagements in halls'],
        'starting_price' => '5000000',
        'is_active' => true,
        'packages' => [
            [
                'title' => ['ar' => 'العرض الشامل', 'en' => 'Comprehensive Offer'],
                'price' => '5000000',
                'features' => [
                    'ar' => [
                        'التصوير باستخدام 3 كاميرات',
                        'جلسة تصوير للعروسين قبل بداية الحفل',
                        'تصوير الحفل كاملاً مع الأهل والضيوف',
                        'تصوير فيديو برومو',
                        'تصوير فيلم كامل للحفل Full Movie',
                        'تسليم جميع الصور والفيديوهات على فلاشة خلال شهر',
                        'دفتر صور متوسط الحجم هدية للعروسين'
                    ],
                    'en' => [
                        'Photography using 3 cameras',
                        'Couples session before the party',
                        'Full party photography with family and guests',
                        'Promo video',
                        'Full Movie for the party',
                        'Delivery of all media on Flash Drive in 1 month',
                        'Medium photo book gift for the couple'
                    ]
                ]
            ]
        ]
    ]
];

$sortOrder = 1;
foreach ($services as $serviceData) {
    $packages = $serviceData['packages'];
    unset($serviceData['packages']);
    
    $serviceData['sort_order'] = $sortOrder++;
    $service = \App\Models\Service::create($serviceData);

    $packageSortOrder = 1;
    foreach ($packages as $packageData) {
        $packageData['sort_order'] = $packageSortOrder++;
        $service->packages()->create($packageData);
    }
}

echo "Services and packages successfully updated!\n";
