<?php

namespace App\Filament\Resources\WebsiteSettingResource\Pages;

use App\Exceptions\ExchangeRateFetchException;
use App\Filament\Resources\WebsiteSettingResource;
use App\Models\WebsiteSetting;
use App\Services\CurrencyService;
use App\Services\ExchangeRateService;
use Carbon\CarbonImmutable;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\EditRecord\Concerns\Translatable;

class EditWebsiteSetting extends EditRecord
{
    use Translatable;

    protected static string $resource = WebsiteSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\LocaleSwitcher::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var WebsiteSetting $record */
        $record = $this->record;
        $exchangeRateService = app(ExchangeRateService::class);

        $previousMode = $record->exchange_rate_mode ?: ExchangeRateService::MODE_MANUAL;
        $requestedMode = in_array($data['exchange_rate_mode'] ?? null, ExchangeRateService::ALLOWED_MODES, true)
            ? $data['exchange_rate_mode']
            : ExchangeRateService::MODE_MANUAL;

        $data['exchange_rate_mode'] = $requestedMode;

        // MANUAL MODE: apply manual rate immediately, preserve last automatic rate untouched
        if ($requestedMode === ExchangeRateService::MODE_MANUAL) {
            $manualRate = $data['manual_usd_exchange_rate'] ?? null;

            if (($manualRate === null || $manualRate === '') && $previousMode === ExchangeRateService::MODE_AUTOMATIC && $record->manual_usd_exchange_rate) {
                $manualRate = $record->manual_usd_exchange_rate;
                $data['manual_usd_exchange_rate'] = $manualRate;
            }

            if ($manualRate !== null && $manualRate !== '' && is_numeric($manualRate) && (float) $manualRate > 0) {
                $data['usd_exchange_rate'] = number_format((float) $manualRate, 4, '.', '');
                $data['usd_exchange_rate_updated_at'] = CarbonImmutable::now('UTC');
            } else {
                $data['manual_usd_exchange_rate'] = null;
                $data['usd_exchange_rate'] = null;
                $data['usd_exchange_rate_updated_at'] = null;
            }

            // Always preserve automatic telemetry and previous auto rate
            $data['auto_usd_exchange_rate'] = $record->auto_usd_exchange_rate;

            return $data;
        }

        // AUTOMATIC MODE
        $source = $exchangeRateService->normalizeSource($data['exchange_rate_source'] ?? $record->exchange_rate_source);
        $type = $exchangeRateService->normalizeType($data['exchange_rate_type'] ?? $record->exchange_rate_type);
        $data['exchange_rate_source'] = $source;
        $data['exchange_rate_type'] = $type;
        $data['exchange_rate_update_frequency'] = $exchangeRateService->normalizeFrequency($data['exchange_rate_update_frequency'] ?? $record->exchange_rate_update_frequency);

        // Preserve previously saved manual rate separately
        $data['manual_usd_exchange_rate'] = $record->manual_usd_exchange_rate;

        $switchingToAutomatic = $previousMode !== ExchangeRateService::MODE_AUTOMATIC;
        $providerConfigChanged = $source !== $record->exchange_rate_source || $type !== $record->exchange_rate_type;
        $needsImmediateFetch = $switchingToAutomatic || $providerConfigChanged || $record->auto_usd_exchange_rate === null;

        if (! $needsImmediateFetch) {
            // Stay on existing valid automatic rate without unnecessary external API call
            $data['usd_exchange_rate'] = $record->auto_usd_exchange_rate;

            return $data;
        }

        $attemptedAt = CarbonImmutable::now('UTC');

        try {
            $quote = $exchangeRateService->fetchFreshQuoteForActivation($source, $type);

            $data['auto_usd_exchange_rate'] = $quote->rate;
            $data['usd_exchange_rate'] = $quote->rate;
            $data['usd_exchange_rate_updated_at'] = $attemptedAt;
            $data['exchange_rate_last_fetched_at'] = $attemptedAt;
            $data['exchange_rate_last_attempted_at'] = $attemptedAt;
            $data['exchange_rate_provider_timestamp'] = $quote->providerTimestampUtc;
            $data['exchange_rate_last_status'] = ExchangeRateService::STATUS_SUCCESS;
            $data['exchange_rate_last_error'] = null;

            Notification::make()
                ->title(__('messages.exchange_rate_auto_activated'))
                ->body(__('messages.exchange_rate_effective_updated', [
                    'rate' => app(CurrencyService::class)->formatNumber($quote->rate, 2),
                ]))
                ->success()
                ->send();
        } catch (ExchangeRateFetchException $e) {
            // Do not activate automatic mode if switching from manual failed; preserve current effective rate
            $data['exchange_rate_mode'] = $previousMode;
            $data['exchange_rate_source'] = $record->exchange_rate_source ?: ExchangeRateService::SOURCE_MARKET;
            $data['exchange_rate_type'] = $record->exchange_rate_type ?: ExchangeRateService::TYPE_MID;
            $data['usd_exchange_rate'] = $record->usd_exchange_rate;
            $data['auto_usd_exchange_rate'] = $record->auto_usd_exchange_rate;
            $data['exchange_rate_last_attempted_at'] = $attemptedAt;
            $data['exchange_rate_last_status'] = $e->isRateLimited
                ? ExchangeRateService::STATUS_RATE_LIMITED
                : ExchangeRateService::STATUS_FAILED;
            $data['exchange_rate_last_error'] = mb_substr($e->getMessage(), 0, 500);

            Notification::make()
                ->title(__('messages.exchange_rate_fetch_failed'))
                ->body($e->getMessage())
                ->danger()
                ->send();
        }

        return $data;
    }

    protected function afterSave(): void
    {
        app(CurrencyService::class)->clearCache();
    }
}
