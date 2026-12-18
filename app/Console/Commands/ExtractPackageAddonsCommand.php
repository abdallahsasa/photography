<?php

namespace App\Console\Commands;

use App\Models\PackageAddon;
use App\Models\ServicePackage;
use Illuminate\Console\Command;

class ExtractPackageAddonsCommand extends Command
{
    protected $signature = 'addons:extract-from-features {--dry-run : Report detected embedded monetary add-ons without writing to the database}';

    protected $description = 'Idempotently extract known embedded monetary add-ons from service_packages.features into structured PackageAddon records without deleting original feature text.';

    /**
     * Known unambiguous add-on definitions matched against existing Arabic/English feature text.
     *
     * @var array<string, array<string, mixed>>
     */
    private const KNOWN_ADDONS = [
        'flower_swing' => [
            'patterns' => ['مرجوحة الورد', 'flower swing'],
            'price_old_syp' => 40000.00,
            'supports_quantity' => false,
            'max_quantity' => 1,
            'sort_order' => 1,
            'name' => [
                'ar' => 'مرجوحة الورد',
                'en' => 'Flower Swing',
                'tr' => 'Çiçek Salıncağı',
            ],
            'description' => [
                'ar' => 'إضافة مرجوحة الورد المميزة لجلسة التخرج',
                'en' => 'Decorative flower swing addition for graduation sessions',
                'tr' => 'Mezuniyet çekimleri için çiçek salıncağı eklentisi',
            ],
        ],
        'graduation_boxes' => [
            'patterns' => ['بوكسات التخرج', 'graduation box'],
            'price_old_syp' => 50000.00,
            'supports_quantity' => false,
            'max_quantity' => 1,
            'sort_order' => 2,
            'name' => [
                'ar' => 'بوكسات التخرج (متوفر 4 ألوان)',
                'en' => 'Graduation Boxes (4 colors available)',
                'tr' => 'Mezuniyet Kutuları (4 renk seçeneği)',
            ],
            'description' => [
                'ar' => 'إضافة بوكسات التخرج بأربعة ألوان مميزة',
                'en' => 'Optional graduation props boxes available in 4 colors',
                'tr' => '4 farklı renkte mezuniyet kutusu eklentisi',
            ],
        ],
        'extra_edited_photo' => [
            'patterns' => ['صورة إضافية', 'additional edited photo', 'extra edited photo'],
            'price_old_syp' => 12000.00,
            'supports_quantity' => true,
            'max_quantity' => 30,
            'sort_order' => 3,
            'name' => [
                'ar' => 'تعديل صورة إضافية',
                'en' => 'Additional Edited Photo',
                'tr' => 'Ek Düzenlenmiş Fotoğraf',
            ],
            'description' => [
                'ar' => 'تعديل احترافي كامل لكل صورة إضافية من اختياركم',
                'en' => 'Full professional retouching per additional photo',
                'tr' => 'Seçtiğiniz her ek fotoğraf için tam profesyonel düzenleme',
            ],
        ],
    ];

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $packages = ServicePackage::with('service')->orderBy('id')->get();
        $rows = [];
        $createdOrLinked = 0;

        foreach ($packages as $package) {
            $allFeatureText = mb_strtolower(implode(' ', array_merge(
                (array) ($package->getTranslation('features', 'ar', false) ?: []),
                (array) ($package->getTranslation('features', 'en', false) ?: []),
            )));

            foreach (self::KNOWN_ADDONS as $key => $spec) {
                $matched = false;
                foreach ($spec['patterns'] as $pattern) {
                    if (str_contains($allFeatureText, mb_strtolower($pattern))) {
                        $matched = true;
                        break;
                    }
                }

                if (! $matched) {
                    continue;
                }

                $rows[] = [
                    'Package' => "#{$package->id} " . $package->getTranslation('title', 'en'),
                    'Add-on' => $spec['name']['en'],
                    'Old SYP' => number_format($spec['price_old_syp'], 0),
                    'New SYP' => number_format($spec['price_old_syp'] / 100, 0),
                    'Mode' => $dryRun ? 'DRY-RUN' : 'SYNCED',
                ];

                if (! $dryRun) {
                    $addon = PackageAddon::query()
                        ->where('name->en', $spec['name']['en'])
                        ->first();

                    if (! $addon) {
                        $addon = PackageAddon::create([
                            'name' => $spec['name'],
                            'description' => $spec['description'],
                            'price' => $spec['price_old_syp'],
                            'supports_quantity' => $spec['supports_quantity'],
                            'max_quantity' => $spec['max_quantity'],
                            'is_active' => true,
                            'sort_order' => $spec['sort_order'],
                        ]);
                    }

                    $addon->packages()->syncWithoutDetaching([$package->id]);
                    $createdOrLinked++;
                }
            }
        }

        if (empty($rows)) {
            $this->info('No known embedded monetary add-ons detected in service_packages.features.');

            return self::SUCCESS;
        }

        $this->table(['Package', 'Add-on', 'Old SYP', 'New SYP', 'Mode'], $rows);

        if ($dryRun) {
            $this->comment('Dry-run complete. Re-run without --dry-run to create and link add-ons idempotently.');
        } else {
            $this->info("Idempotently synced {$createdOrLinked} package add-on links without modifying original feature text.");
        }

        return self::SUCCESS;
    }
}
