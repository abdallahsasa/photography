<?php

namespace App\Services;

use App\Contracts\ExchangeRateProviderInterface;
use App\Data\ExchangeRateQuote;
use App\Exceptions\ExchangeRateFetchException;
use App\Models\WebsiteSetting;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExchangeRateService
{
    public const MODE_AUTOMATIC = 'automatic';
    public const MODE_MANUAL = 'manual';

    public const SOURCE_MARKET = 'market';
    public const SOURCE_CBS = 'cbs';

    public const TYPE_BUY = 'buy';
    public const TYPE_SELL = 'sell';
    public const TYPE_MID = 'mid';

    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';
    public const STATUS_RATE_LIMITED = 'rate_limited';

    public const ALLOWED_MODES = [
        self::MODE_AUTOMATIC,
        self::MODE_MANUAL,
    ];

    public const ALLOWED_SOURCES = [
        self::SOURCE_MARKET,
        self::SOURCE_CBS,
    ];

    public const ALLOWED_TYPES = [
        self::TYPE_BUY,
        self::TYPE_SELL,
        self::TYPE_MID,
    ];

    public const ALLOWED_FREQUENCIES = [
        30,
        60,
        360,
        720,
        1440,
    ];

    public const LOCK_KEY = 'exchange-rate:update-lock';
    public const REFRESH_COOLDOWN_KEY = 'exchange-rate:refresh-cooldown';
    public const STALE_THRESHOLD_HOURS = 24;

    public function __construct(
        private readonly ExchangeRateProviderInterface $provider,
        private readonly CurrencyService $currencyService,
    ) {}

    /**
     * Check whether a scheduled automatic update is currently due.
     */
    public function shouldRunScheduledUpdate(?WebsiteSetting $setting = null): bool
    {
        $setting ??= WebsiteSetting::query()->first();

        if (! $setting || $setting->exchange_rate_mode !== self::MODE_AUTOMATIC) {
            return false;
        }

        $now = CarbonImmutable::now('UTC');

        // Back off for 5 minutes after a recent failed attempt to avoid hammering a down API
        if (
            $setting->exchange_rate_last_status !== self::STATUS_SUCCESS
            && $setting->exchange_rate_last_attempted_at !== null
            && $now->lessThan($setting->exchange_rate_last_attempted_at->toImmutable()->utc()->addMinutes(5))
        ) {
            return false;
        }

        if ($setting->exchange_rate_last_fetched_at === null || $setting->auto_usd_exchange_rate === null) {
            return true;
        }

        $frequency = $this->normalizeFrequency($setting->exchange_rate_update_frequency);
        $nextDue = $setting->exchange_rate_last_fetched_at->toImmutable()->utc()->addMinutes($frequency);

        return $now->greaterThanOrEqualTo($nextDue);
    }

    /**
     * Run a scheduled automatic exchange rate update.
     *
     * @return array{status: 'updated'|'skipped'|'locked'|'failed', message: string, rate: ?string}
     */
    public function runScheduledUpdate(bool $force = false): array
    {
        $setting = WebsiteSetting::query()->first();

        if (! $setting) {
            return ['status' => 'skipped', 'message' => 'Website settings record not found.', 'rate' => null];
        }

        if ($setting->exchange_rate_mode !== self::MODE_AUTOMATIC) {
            return ['status' => 'skipped', 'message' => 'Manual exchange rate mode is active.', 'rate' => $setting->usd_exchange_rate];
        }

        if (! $force && ! $this->shouldRunScheduledUpdate($setting)) {
            return ['status' => 'skipped', 'message' => 'Scheduled update is not due yet.', 'rate' => $setting->usd_exchange_rate];
        }

        return $this->fetchAndPersist(
            settingId: $setting->id,
            source: $this->normalizeSource($setting->exchange_rate_source),
            type: $this->normalizeType($setting->exchange_rate_type),
            applyAsAutomaticActivation: false,
            ignoreOrderCheck: false,
        );
    }

    /**
     * Immediately refresh provider exchange rate from the Filament admin panel.
     * In manual mode, updates provider telemetry & auto_usd_exchange_rate WITHOUT overriding the manual effective rate.
     *
     * @return array{status: 'updated'|'locked'|'cooldown'|'failed', message: string, rate: ?string}
     */
    public function refreshForAdmin(
        WebsiteSetting $setting,
        ?string $source = null,
        ?string $type = null,
        bool $bypassCooldown = false,
    ): array {
        $cooldownSeconds = max(0, (int) config('services.lirascope.refresh_cooldown_seconds', 15));

        if (! $bypassCooldown && $cooldownSeconds > 0 && Cache::has(self::REFRESH_COOLDOWN_KEY)) {
            return [
                'status' => 'cooldown',
                'message' => __('messages.exchange_rate_refresh_cooldown', ['seconds' => $cooldownSeconds]),
                'rate' => $setting->usd_exchange_rate,
            ];
        }

        $targetSource = $this->normalizeSource($source ?? $setting->exchange_rate_source);
        $targetType = $this->normalizeType($type ?? $setting->exchange_rate_type);
        $sourceOrTypeChanged = $targetSource !== $setting->exchange_rate_source || $targetType !== $setting->exchange_rate_type;

        $result = $this->fetchAndPersist(
            settingId: $setting->id,
            source: $targetSource,
            type: $targetType,
            applyAsAutomaticActivation: false,
            ignoreOrderCheck: $sourceOrTypeChanged,
        );

        if ($cooldownSeconds > 0 && $result['status'] !== 'locked') {
            Cache::put(self::REFRESH_COOLDOWN_KEY, true, now()->addSeconds($cooldownSeconds));
        }

        return $result;
    }

    /**
     * Fetch a fresh quote for activating automatic mode (or switching source/type while in automatic mode).
     *
     * @throws ExchangeRateFetchException
     */
    public function fetchFreshQuoteForActivation(string $source, string $type): ExchangeRateQuote
    {
        return $this->provider->fetchUsdRate(
            $this->normalizeSource($source),
            $this->normalizeType($type),
        );
    }

    /**
     * Check whether automatic exchange rate data is older than 24 hours.
     */
    public function isAutomaticDataStale(?WebsiteSetting $setting): bool
    {
        if (! $setting || $setting->exchange_rate_mode !== self::MODE_AUTOMATIC) {
            return false;
        }

        $threshold = CarbonImmutable::now('UTC')->subHours(self::STALE_THRESHOLD_HOURS);

        if ($setting->exchange_rate_last_fetched_at === null) {
            return true;
        }

        if ($setting->exchange_rate_last_fetched_at->toImmutable()->utc()->lessThan($threshold)) {
            return true;
        }

        if (
            $setting->exchange_rate_provider_timestamp !== null
            && $setting->exchange_rate_provider_timestamp->toImmutable()->utc()->lessThan($threshold)
        ) {
            return true;
        }

        return false;
    }

    /**
     * Compute the next scheduled automatic update timestamp in UTC (or null in manual mode).
     */
    public function getNextScheduledUpdate(?WebsiteSetting $setting): ?CarbonImmutable
    {
        if (! $setting || $setting->exchange_rate_mode !== self::MODE_AUTOMATIC) {
            return null;
        }

        $frequency = $this->normalizeFrequency($setting->exchange_rate_update_frequency);

        if ($setting->exchange_rate_last_fetched_at === null) {
            return CarbonImmutable::now('UTC');
        }

        return $setting->exchange_rate_last_fetched_at->toImmutable()->utc()->addMinutes($frequency);
    }

    /**
     * Core locked fetch-and-persist operation with race-condition protection.
     *
     * @return array{status: 'updated'|'locked'|'failed', message: string, rate: ?string}
     */
    private function fetchAndPersist(
        int $settingId,
        string $source,
        string $type,
        bool $applyAsAutomaticActivation,
        bool $ignoreOrderCheck,
    ): array {
        $lock = Cache::lock(self::LOCK_KEY, 30);

        if (! $lock->get()) {
            return [
                'status' => 'locked',
                'message' => __('messages.exchange_rate_update_in_progress'),
                'rate' => null,
            ];
        }

        $attemptedAt = CarbonImmutable::now('UTC');

        try {
            $quote = $this->provider->fetchUsdRate($source, $type);

            $outcome = DB::transaction(function () use ($settingId, $quote, $attemptedAt, $applyAsAutomaticActivation, $ignoreOrderCheck): array {
                /** @var WebsiteSetting|null $fresh */
                $fresh = WebsiteSetting::query()->whereKey($settingId)->lockForUpdate()->first();

                if (! $fresh) {
                    return ['status' => 'failed', 'message' => 'Website settings record not found.', 'rate' => null];
                }

                // Reject stale / out-of-order provider responses when source & type have not changed
                if (
                    ! $ignoreOrderCheck
                    && $fresh->exchange_rate_provider_timestamp !== null
                    && $fresh->exchange_rate_source === $quote->source
                    && $fresh->exchange_rate_type === $quote->type
                    && $quote->providerTimestampUtc->lessThan($fresh->exchange_rate_provider_timestamp->toImmutable()->utc())
                ) {
                    $fresh->exchange_rate_last_attempted_at = $attemptedAt;
                    $fresh->exchange_rate_last_status = self::STATUS_FAILED;
                    $fresh->exchange_rate_last_error = 'Rejected out-of-order provider response with older timestamp.';
                    $fresh->saveQuietly();

                    return [
                        'status' => 'failed',
                        'message' => $fresh->exchange_rate_last_error,
                        'rate' => $fresh->usd_exchange_rate,
                    ];
                }

                // Always persist provider telemetry and latest automatic rate
                $fresh->auto_usd_exchange_rate = $quote->rate;
                $fresh->exchange_rate_last_fetched_at = $attemptedAt;
                $fresh->exchange_rate_last_attempted_at = $attemptedAt;
                $fresh->exchange_rate_provider_timestamp = $quote->providerTimestampUtc;
                $fresh->exchange_rate_last_status = self::STATUS_SUCCESS;
                $fresh->exchange_rate_last_error = null;

                // Race-condition protection: ONLY update effective usd_exchange_rate if still in automatic mode
                if ($applyAsAutomaticActivation || $fresh->exchange_rate_mode === self::MODE_AUTOMATIC) {
                    $fresh->usd_exchange_rate = $quote->rate;
                    $fresh->usd_exchange_rate_updated_at = $attemptedAt;
                }

                $fresh->save();

                return [
                    'status' => 'updated',
                    'message' => __('messages.exchange_rate_refresh_success'),
                    'rate' => $fresh->usd_exchange_rate,
                ];
            });

            $this->currencyService->clearCache();

            return $outcome;
        } catch (ExchangeRateFetchException $e) {
            Log::warning('Exchange rate update failed', [
                'provider' => $this->provider->providerName(),
                'source' => $source,
                'type' => $type,
                'rate_limited' => $e->isRateLimited,
                'error' => $e->getMessage(),
            ]);

            $this->recordFailure($settingId, $attemptedAt, $e->getMessage(), $e->isRateLimited);

            return [
                'status' => 'failed',
                'message' => $e->getMessage(),
                'rate' => WebsiteSetting::query()->whereKey($settingId)->value('usd_exchange_rate'),
            ];
        } catch (\Throwable $e) {
            Log::error('Unexpected error during exchange rate update', [
                'provider' => $this->provider->providerName(),
                'error' => $e->getMessage(),
            ]);

            $this->recordFailure($settingId, $attemptedAt, 'Unexpected error while updating exchange rate.', false);

            return [
                'status' => 'failed',
                'message' => __('messages.exchange_rate_fetch_failed'),
                'rate' => WebsiteSetting::query()->whereKey($settingId)->value('usd_exchange_rate'),
            ];
        } finally {
            $lock->release();
        }
    }

    private function recordFailure(int $settingId, CarbonImmutable $attemptedAt, string $errorMessage, bool $isRateLimited): void
    {
        try {
            DB::transaction(function () use ($settingId, $attemptedAt, $errorMessage, $isRateLimited): void {
                $fresh = WebsiteSetting::query()->whereKey($settingId)->lockForUpdate()->first();
                if (! $fresh) {
                    return;
                }

                // Never overwrite usd_exchange_rate, manual_usd_exchange_rate, or auto_usd_exchange_rate on failure
                $fresh->exchange_rate_last_attempted_at = $attemptedAt;
                $fresh->exchange_rate_last_status = $isRateLimited ? self::STATUS_RATE_LIMITED : self::STATUS_FAILED;
                $fresh->exchange_rate_last_error = mb_substr($errorMessage, 0, 500);
                $fresh->saveQuietly();
            });
        } catch (\Throwable $e) {
            Log::error('Failed to record exchange rate error metadata', ['error' => $e->getMessage()]);
        }
    }

    public function normalizeSource(?string $source): string
    {
        return in_array($source, self::ALLOWED_SOURCES, true) ? $source : self::SOURCE_MARKET;
    }

    public function normalizeType(?string $type): string
    {
        return in_array($type, self::ALLOWED_TYPES, true) ? $type : self::TYPE_MID;
    }

    public function normalizeFrequency(mixed $frequency): int
    {
        $int = (int) $frequency;

        return in_array($int, self::ALLOWED_FREQUENCIES, true) ? $int : 60;
    }
}
