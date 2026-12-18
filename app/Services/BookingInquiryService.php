<?php

namespace App\Services;

use App\Models\PackageAddon;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\WebsiteSetting;

class BookingInquiryService
{
    public function __construct(
        private readonly CurrencyService $currencyService,
    ) {}

    /**
     * Authoritatively calculate a booking inquiry total from database prices and build a localized WhatsApp URL.
     *
     * @param  array<int, array{id: int, quantity?: int}>  $selectedAddons
     * @return array{
     *   service_title: string,
     *   package_title: string,
     *   currency: string,
     *   total_old_syp: string,
     *   total_formatted: string,
     *   addons: array<int, array{id: int, name: string, quantity: int, line_total_formatted: string}>,
     *   message: string,
     *   whatsapp_url: string
     * }
     */
    public function buildInquiry(
        ServicePackage $package,
        array $selectedAddons = [],
        ?string $preferredDate = null,
        ?string $notes = null,
        ?string $currency = null,
        ?string $locale = null,
    ): array {
        $locale ??= app()->getLocale();
        $resolvedCurrency = $this->currencyService->resolveCurrency($currency ?? $this->currencyService->getCurrentCurrency());

        $package->loadMissing(['service', 'activeAddons']);
        $service = $package->service;

        // Authoritative base price in OLD SYP from DB (never trust client-submitted amounts)
        $baseOld = $package->price !== null ? number_format((float) $package->price, 2, '.', '') : '0.00';
        $runningTotalOld = $baseOld;

        // Index active add-ons explicitly belonging to this package (prevents double-counting and unauthorized add-ons)
        $allowedAddons = $package->activeAddons->keyBy('id');
        $seenIds = [];
        $resolvedAddons = [];

        foreach ($selectedAddons as $item) {
            $addonId = (int) ($item['id'] ?? 0);

            if ($addonId <= 0 || isset($seenIds[$addonId]) || ! $allowedAddons->has($addonId)) {
                continue;
            }

            $seenIds[$addonId] = true;
            /** @var PackageAddon $addon */
            $addon = $allowedAddons->get($addonId);

            $qty = $addon->supports_quantity
                ? max(1, min((int) ($item['quantity'] ?? 1), max(1, (int) $addon->max_quantity)))
                : 1;

            $unitOld = number_format((float) $addon->price, 2, '.', '');
            $lineOld = function_exists('bcmul')
                ? bcmul($unitOld, (string) $qty, 2)
                : number_format(((float) $unitOld) * $qty, 2, '.', '');

            $runningTotalOld = function_exists('bcadd')
                ? bcadd($runningTotalOld, $lineOld, 2)
                : number_format(((float) $runningTotalOld) + ((float) $lineOld), 2, '.', '');

            $resolvedAddons[] = [
                'id' => $addon->id,
                'name' => $addon->getTranslation('name', $locale),
                'quantity' => $qty,
                'supports_quantity' => (bool) $addon->supports_quantity,
                'line_total_formatted' => (string) $this->currencyService->formatFromOld($lineOld, $resolvedCurrency, $locale),
            ];
        }

        $totalFormatted = (string) ($this->currencyService->formatFromOld($runningTotalOld, $resolvedCurrency, $locale) ?? '');
        $serviceTitle = $service ? $service->getTranslation('title', $locale) : '';
        $packageTitle = $package->getTranslation('title', $locale);

        $lines = [
            __('messages.wa_greeting', [], $locale),
            '',
        ];

        if ($serviceTitle !== '') {
            $lines[] = __('messages.wa_service_label', [], $locale) . ': ' . $serviceTitle;
        }

        $lines[] = __('messages.wa_package_label', [], $locale) . ': ' . $packageTitle;

        if ($preferredDate) {
            $lines[] = __('messages.wa_date_label', [], $locale) . ': ' . $preferredDate;
        }

        if (! empty($resolvedAddons)) {
            $addonSummary = implode(', ', array_map(
                fn (array $a) => $a['supports_quantity'] && $a['quantity'] > 1
                    ? "{$a['name']} × {$a['quantity']}"
                    : $a['name'],
                $resolvedAddons
            ));
            $lines[] = __('messages.wa_addons_label', [], $locale) . ': ' . $addonSummary;
        }

        if ($totalFormatted !== '') {
            $lines[] = __('messages.wa_total_label', [], $locale) . ': ' . $totalFormatted;
        }

        if ($notes !== null && trim($notes) !== '') {
            $lines[] = __('messages.wa_notes_label', [], $locale) . ': ' . trim($notes);
        }

        $lines[] = '';
        $lines[] = __('messages.wa_availability_question', [], $locale);

        $message = implode("\n", $lines);
        $whatsappNumber = preg_replace('/[^0-9]/', '', (string) (WebsiteSetting::query()->value('whatsapp_number') ?? ''));
        $whatsappUrl = $whatsappNumber !== ''
            ? "https://wa.me/{$whatsappNumber}?text=" . rawurlencode($message)
            : '#';

        return [
            'service_title' => $serviceTitle,
            'package_title' => $packageTitle,
            'currency' => $resolvedCurrency,
            'total_old_syp' => $runningTotalOld,
            'total_formatted' => $totalFormatted,
            'addons' => $resolvedAddons,
            'message' => $message,
            'whatsapp_url' => $whatsappUrl,
        ];
    }

    /**
     * Build a localized "Book a similar session" WhatsApp link for a gallery item / service.
     */
    public function buildSimilarSessionUrl(?Service $service, ?string $photoTitle = null, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $whatsappNumber = preg_replace('/[^0-9]/', '', (string) (WebsiteSetting::query()->value('whatsapp_number') ?? ''));

        if ($whatsappNumber === '') {
            return route('contact');
        }

        $lines = [
            __('messages.wa_similar_greeting', [], $locale),
        ];

        if ($service) {
            $lines[] = __('messages.wa_service_label', [], $locale) . ': ' . $service->getTranslation('title', $locale);
        }

        if ($photoTitle) {
            $lines[] = __('messages.wa_reference_label', [], $locale) . ': ' . $photoTitle;
        }

        $lines[] = __('messages.wa_availability_question', [], $locale);

        return "https://wa.me/{$whatsappNumber}?text=" . rawurlencode(implode("\n", $lines));
    }
}
