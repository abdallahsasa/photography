<?php

namespace App\Services\ExchangeRateProviders;

use App\Contracts\ExchangeRateProviderInterface;
use App\Data\ExchangeRateQuote;
use App\Exceptions\ExchangeRateFetchException;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class LiraScopeProvider implements ExchangeRateProviderInterface
{
    public const SOURCE_MARKET = 'market';
    public const SOURCE_CBS = 'cbs';

    public const TYPE_BUY = 'buy';
    public const TYPE_SELL = 'sell';
    public const TYPE_MID = 'mid';

    private const SOURCE_KEY_MAP = [
        self::SOURCE_MARKET => 'marketRates',
        self::SOURCE_CBS => 'cbsRates',
    ];

    private const ALLOWED_TYPES = [
        self::TYPE_BUY,
        self::TYPE_SELL,
        self::TYPE_MID,
    ];

    public function providerName(): string
    {
        return 'LiraScope';
    }

    public function fetchUsdRate(string $source, string $type): ExchangeRateQuote
    {
        if (! isset(self::SOURCE_KEY_MAP[$source])) {
            throw new ExchangeRateFetchException("Unsupported exchange rate source: {$source}.");
        }

        if (! in_array($type, self::ALLOWED_TYPES, true)) {
            throw new ExchangeRateFetchException("Unsupported exchange rate type: {$type}.");
        }

        $config = config('services.lirascope', []);
        $endpoint = (string) ($config['endpoint'] ?? 'https://lirascope.syria-cloud.sy/api/v1/rates/latest');
        $connectTimeout = max(1, (int) ($config['connect_timeout'] ?? 5));
        $timeout = max(2, (int) ($config['timeout'] ?? 10));
        $retries = max(0, (int) ($config['retries'] ?? 2));
        $retrySleepMs = max(100, (int) ($config['retry_sleep_ms'] ?? 400));
        $verifySsl = (bool) ($config['verify_ssl'] ?? true);
        $userAgent = (string) ($config['user_agent'] ?? 'PhotographyPortfolio/1.0 (Laravel)');

        $headers = [
            'Accept' => 'application/json',
            'User-Agent' => $userAgent,
        ];

        if (! empty($config['api_key']) && ! empty($config['api_secret'])) {
            $headers['X-Api-Key'] = (string) $config['api_key'];
            $headers['X-Api-Secret'] = (string) $config['api_secret'];
        }

        try {
            $pending = Http::withHeaders($headers)
                ->withOptions(['verify' => $verifySsl])
                ->connectTimeout($connectTimeout)
                ->timeout($timeout);

            if ($retries > 0) {
                $pending = $pending->retry(
                    $retries,
                    $retrySleepMs,
                    function (\Exception $exception): bool {
                        // Retry only on transient network errors or 5xx server errors; never hammer on 429 or 4xx
                        if ($exception instanceof ConnectionException) {
                            return true;
                        }

                        if ($exception instanceof RequestException && $exception->response) {
                            return $exception->response->serverError();
                        }

                        return false;
                    },
                    throw: false
                );
            }

            $response = $pending->get($endpoint, [
                'currencies' => 'USD',
            ]);
        } catch (ConnectionException $e) {
            throw new ExchangeRateFetchException('Unable to connect to LiraScope API.', false, 0, $e);
        } catch (\Throwable $e) {
            throw new ExchangeRateFetchException('Unexpected error while contacting LiraScope API.', false, 0, $e);
        }

        if ($response->status() === 429) {
            throw new ExchangeRateFetchException('LiraScope API rate limit exceeded. Please try again later.', true, 429);
        }

        if (! $response->successful()) {
            throw new ExchangeRateFetchException("LiraScope API returned HTTP {$response->status()}.", false, $response->status());
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            throw new ExchangeRateFetchException('LiraScope API returned invalid JSON.');
        }

        $sourceKey = self::SOURCE_KEY_MAP[$source];
        $ratesList = $payload[$sourceKey] ?? null;

        if (! is_array($ratesList) || empty($ratesList)) {
            throw new ExchangeRateFetchException("LiraScope API response is missing {$sourceKey}.");
        }

        $usdEntry = null;
        foreach ($ratesList as $entry) {
            if (is_array($entry) && strtoupper((string) ($entry['currency'] ?? '')) === 'USD') {
                $usdEntry = $entry;
                break;
            }
        }

        if ($usdEntry === null) {
            throw new ExchangeRateFetchException('LiraScope API response does not contain USD rate data.');
        }

        $rawRate = $usdEntry[$type] ?? null;

        if ($rawRate === null || $rawRate === '' || ! is_numeric($rawRate) || is_bool($rawRate)) {
            throw new ExchangeRateFetchException("LiraScope API returned an invalid {$type} rate value.");
        }

        $numericRate = (float) $rawRate;
        $minRate = (float) ($config['min_rate'] ?? 1);
        $maxRate = (float) ($config['max_rate'] ?? 10000);

        if (! is_finite($numericRate) || $numericRate <= 0) {
            throw new ExchangeRateFetchException('LiraScope API returned a zero or negative exchange rate.');
        }

        // Guard against wrong denomination (e.g., Old SYP scale instead of New SYP per 1 USD)
        if ($numericRate < $minRate || $numericRate >= $maxRate) {
            throw new ExchangeRateFetchException(
                "LiraScope API returned an out-of-range exchange rate ({$numericRate}), possibly wrong currency denomination."
            );
        }

        $rawTimestamp = $usdEntry['timestampUtc'] ?? $payload['timestampUtc'] ?? null;

        if (! is_string($rawTimestamp) || trim($rawTimestamp) === '') {
            throw new ExchangeRateFetchException('LiraScope API response is missing a valid provider timestamp.');
        }

        try {
            $providerTimestamp = CarbonImmutable::parse($rawTimestamp)->utc();
        } catch (\Throwable $e) {
            throw new ExchangeRateFetchException('LiraScope API returned an unparseable provider timestamp.', false, 0, $e);
        }

        // Reject absurdly future timestamps (> 15 minutes ahead of UTC now)
        if ($providerTimestamp->greaterThan(CarbonImmutable::now('UTC')->addMinutes(15))) {
            throw new ExchangeRateFetchException('LiraScope API returned a future provider timestamp.');
        }

        // Format cleanly with 4 decimal precision (never divide by 100 — LiraScope already reports NEW SYP)
        $normalizedRate = number_format($numericRate, 4, '.', '');

        return new ExchangeRateQuote(
            rate: $normalizedRate,
            currency: 'USD',
            source: $source,
            type: $type,
            providerTimestampUtc: $providerTimestamp,
            providerName: $this->providerName(),
        );
    }
}
