<?php

namespace App\Services;

use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CurrencyService
{
    public const SYP_NEW = 'SYP_NEW';
    public const SYP_OLD = 'SYP_OLD';
    public const USD = 'USD';

    public const DEFAULT_CURRENCY = self::SYP_NEW;

    public const ALLOWED_CURRENCIES = [
        self::SYP_NEW,
        self::SYP_OLD,
        self::USD,
    ];

    public const COOKIE_NAME = 'selected_currency';
    public const COOKIE_DAYS = 365;
    public const COOKIE_MINUTES = 60 * 24 * self::COOKIE_DAYS;

    private const OLD_TO_NEW_DIVISOR = '100';

    private bool $exchangeRateLoaded = false;
    private ?string $exchangeRate = null;

    /**
     * Clear per-request cached exchange rate.
     */
    public function clearCache(): void
    {
        $this->exchangeRateLoaded = false;
        $this->exchangeRate = null;
    }

    /**
     * Get the configured USD exchange rate (price of 1 USD in New SYP), or null if unset/invalid.
     */
    public function getExchangeRate(): ?string
    {
        if ($this->exchangeRateLoaded) {
            return $this->exchangeRate;
        }

        $this->exchangeRateLoaded = true;
        $this->exchangeRate = null;

        try {
            if (! Schema::hasTable('website_settings') || ! Schema::hasColumn('website_settings', 'usd_exchange_rate')) {
                return null;
            }

            $raw = WebsiteSetting::query()->value('usd_exchange_rate');

            if ($raw === null || $raw === '' || ! is_numeric($raw)) {
                return null;
            }

            $normalized = $this->normalizeDecimal($raw, 4);

            if ($this->compareDecimal($normalized, '0', 4) <= 0) {
                return null;
            }

            $this->exchangeRate = $normalized;
        } catch (\Throwable) {
            $this->exchangeRate = null;
        }

        return $this->exchangeRate;
    }

    /**
     * Whether USD display is currently enabled (valid positive exchange rate configured).
     */
    public function isUsdAvailable(): bool
    {
        return $this->getExchangeRate() !== null;
    }

    /**
     * Validate a currency code against the allowlist and availability rules.
     */
    public function isValidCurrency(?string $currency): bool
    {
        if (! is_string($currency) || ! in_array($currency, self::ALLOWED_CURRENCIES, true)) {
            return false;
        }

        if ($currency === self::USD && ! $this->isUsdAvailable()) {
            return false;
        }

        return true;
    }

    /**
     * Resolve a requested currency code safely, falling back to the default currency.
     */
    public function resolveCurrency(?string $currency): string
    {
        return $this->isValidCurrency($currency) ? $currency : self::DEFAULT_CURRENCY;
    }

    /**
     * Get the active display currency for the current request.
     */
    public function getCurrentCurrency(?Request $request = null): string
    {
        $request ??= request();
        $cookieValue = $request?->cookie(self::COOKIE_NAME);

        return $this->resolveCurrency(is_string($cookieValue) ? $cookieValue : null);
    }

    /**
     * Convert an Old SYP amount (DB base value) to New SYP (divide by 100).
     */
    public function oldToNew(int|float|string|null $oldAmount): ?string
    {
        if ($oldAmount === null || $oldAmount === '' || ! is_numeric($oldAmount)) {
            return null;
        }

        $normalized = $this->normalizeDecimal($oldAmount, 4);

        if (function_exists('bcdiv')) {
            return $this->trimTrailingZeros(bcdiv($normalized, self::OLD_TO_NEW_DIVISOR, 4));
        }

        return $this->trimTrailingZeros(number_format(((float) $normalized) / 100, 4, '.', ''));
    }

    /**
     * Format an Old SYP amount as a clean numeric string in New SYP for Filament form inputs.
     */
    public function oldToNewInput(int|float|string|null $oldAmount): ?string
    {
        return $this->oldToNew($oldAmount);
    }

    /**
     * Convert a New SYP amount to Old SYP for database storage (multiply by 100).
     */
    public function newToOld(int|float|string|null $newAmount): ?string
    {
        if ($newAmount === null || $newAmount === '' || ! is_numeric($newAmount)) {
            return null;
        }

        $normalized = $this->normalizeDecimal($newAmount, 4);

        if (function_exists('bcmul')) {
            return $this->roundDecimal(bcmul($normalized, self::OLD_TO_NEW_DIVISOR, 4), 2);
        }

        return number_format(((float) $normalized) * 100, 2, '.', '');
    }

    /**
     * Convert an Old SYP amount to USD using the configured New SYP per USD exchange rate.
     */
    public function oldToUsd(int|float|string|null $oldAmount): ?string
    {
        if ($oldAmount === null || $oldAmount === '' || ! is_numeric($oldAmount)) {
            return null;
        }

        $rate = $this->getExchangeRate();

        if ($rate === null) {
            return null;
        }

        $newSyp = $this->oldToNew($oldAmount);

        if ($newSyp === null) {
            return null;
        }

        if (function_exists('bcdiv')) {
            $rawUsd = bcdiv($newSyp, $rate, 6);

            return $this->trimTrailingZeros($this->roundDecimal($rawUsd, 2));
        }

        return $this->trimTrailingZeros(number_format(((float) $newSyp) / ((float) $rate), 2, '.', ''));
    }

    /**
     * Convert an Old SYP amount to the target currency (returns numeric string without formatting).
     */
    public function convertFromOld(int|float|string|null $oldAmount, ?string $currency = null): ?string
    {
        if ($oldAmount === null || $oldAmount === '' || ! is_numeric($oldAmount)) {
            return null;
        }

        $resolved = $this->resolveCurrency($currency ?? $this->getCurrentCurrency());

        return match ($resolved) {
            self::SYP_OLD => $this->trimTrailingZeros($this->roundDecimal($this->normalizeDecimal($oldAmount, 4), 2)),
            self::USD => $this->oldToUsd($oldAmount),
            default => $this->trimTrailingZeros($this->roundDecimal($this->oldToNew($oldAmount) ?? '0', 2)),
        };
    }

    /**
     * Format a numeric string with thousands separators and trimmed unnecessary trailing zeros.
     */
    public function formatNumber(string $numericValue, int $maxDecimals = 2): string
    {
        $rounded = $this->roundDecimal($numericValue, $maxDecimals);
        $trimmed = $this->trimTrailingZeros($rounded);

        $negative = str_starts_with($trimmed, '-');
        if ($negative) {
            $trimmed = substr($trimmed, 1);
        }

        $parts = explode('.', $trimmed, 2);
        $intPart = number_format((float) $parts[0], 0, '.', ',');

        if (strlen($parts[0]) > 14) {
            // Avoid float precision loss for very large integers
            $intPart = preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', $parts[0]);
        }

        $result = isset($parts[1]) && $parts[1] !== ''
            ? $intPart . '.' . $parts[1]
            : $intPart;

        return $negative ? '-' . $result : $result;
    }

    /**
     * Return formatted price parts [number, symbol, position] for an Old SYP amount.
     *
     * @return array{number: string, symbol: string, position: 'prefix'|'suffix', formatted: string}|null
     */
    public function formatPartsFromOld(int|float|string|null $oldAmount, ?string $currency = null, ?string $locale = null): ?array
    {
        if ($oldAmount === null || $oldAmount === '' || ! is_numeric($oldAmount)) {
            return null;
        }

        $resolved = $this->resolveCurrency($currency ?? $this->getCurrentCurrency());
        $converted = $this->convertFromOld($oldAmount, $resolved);

        if ($converted === null) {
            return null;
        }

        $number = $this->formatNumber($converted, 2);
        $locale ??= app()->getLocale();

        if ($resolved === self::USD) {
            $symbol = '$';

            return [
                'number' => $number,
                'symbol' => $symbol,
                'position' => 'prefix',
                'formatted' => $symbol . $number,
            ];
        }

        $symbolKey = $resolved === self::SYP_OLD
            ? 'messages.currency_unit_syp_old'
            : 'messages.currency_unit_syp_new';

        $symbol = __($symbolKey, [], $locale);

        return [
            'number' => $number,
            'symbol' => $symbol,
            'position' => 'suffix',
            'formatted' => $number . ' ' . $symbol,
        ];
    }

    /**
     * Format an Old SYP amount into a full display string for the given or active currency.
     */
    public function formatFromOld(int|float|string|null $oldAmount, ?string $currency = null, ?string $locale = null): ?string
    {
        return $this->formatPartsFromOld($oldAmount, $currency, $locale)['formatted'] ?? null;
    }

    /**
     * Build the currency configuration payload passed to the frontend Alpine.js store.
     */
    public function getFrontendConfig(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $usdAvailable = $this->isUsdAvailable();
        $current = $this->getCurrentCurrency();

        return [
            'current' => $current,
            'default' => self::DEFAULT_CURRENCY,
            'usdAvailable' => $usdAvailable,
            'usdRate' => $this->getExchangeRate(),
            'cookieName' => self::COOKIE_NAME,
            'cookieMaxAge' => self::COOKIE_DAYS * 86400,
            'currencies' => [
                self::SYP_NEW => [
                    'code' => self::SYP_NEW,
                    'label' => __('messages.currency_syp_new', [], $locale),
                    'short' => __('messages.currency_short_syp_new', [], $locale),
                    'unit' => __('messages.currency_unit_syp_new', [], $locale),
                    'position' => 'suffix',
                    'available' => true,
                ],
                self::SYP_OLD => [
                    'code' => self::SYP_OLD,
                    'label' => __('messages.currency_syp_old', [], $locale),
                    'short' => __('messages.currency_short_syp_old', [], $locale),
                    'unit' => __('messages.currency_unit_syp_old', [], $locale),
                    'position' => 'suffix',
                    'available' => true,
                ],
                self::USD => [
                    'code' => self::USD,
                    'label' => __('messages.currency_usd', [], $locale),
                    'short' => __('messages.currency_short_usd', [], $locale),
                    'unit' => '$',
                    'position' => 'prefix',
                    'available' => $usdAvailable,
                ],
            ],
        ];
    }

    /**
     * Normalize a numeric input into a fixed-scale decimal string without scientific notation.
     */
    private function normalizeDecimal(int|float|string $value, int $scale): string
    {
        $str = trim((string) $value);

        if (stripos($str, 'e') !== false) {
            return number_format((float) $str, $scale, '.', '');
        }

        if (! str_contains($str, '.')) {
            return $str . '.' . str_repeat('0', $scale);
        }

        [$int, $dec] = explode('.', $str, 2);
        $dec = substr(str_pad($dec, $scale, '0'), 0, $scale);

        return ($int === '' ? '0' : $int) . '.' . $dec;
    }

    /**
     * Round a decimal string half-up to the requested precision using exact string/bcmath arithmetic.
     */
    private function roundDecimal(string $value, int $precision): string
    {
        $negative = str_starts_with($value, '-');
        $abs = $negative ? substr($value, 1) : $value;

        if (! str_contains($abs, '.')) {
            return ($negative ? '-' : '') . $abs;
        }

        if (function_exists('bcadd')) {
            $half = '0.' . str_repeat('0', $precision) . '5';
            $shifted = bcadd($abs, $half, $precision + 1);
            $truncated = bcadd($shifted, '0', $precision);

            return ($negative && bccomp($truncated, '0', $precision) !== 0 ? '-' : '') . $truncated;
        }

        return number_format((float) $value, $precision, '.', '');
    }

    /**
     * Remove unnecessary trailing zeros and trailing decimal point.
     */
    private function trimTrailingZeros(string $value): string
    {
        if (! str_contains($value, '.')) {
            return $value === '-0' ? '0' : $value;
        }

        $trimmed = rtrim(rtrim($value, '0'), '.');

        return ($trimmed === '' || $trimmed === '-0') ? '0' : $trimmed;
    }

    private function compareDecimal(string $left, string $right, int $scale): int
    {
        if (function_exists('bccomp')) {
            return bccomp($left, $right, $scale);
        }

        return (float) $left <=> (float) $right;
    }
}
