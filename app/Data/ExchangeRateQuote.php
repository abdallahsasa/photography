<?php

namespace App\Data;

use Carbon\CarbonImmutable;

readonly class ExchangeRateQuote
{
    public function __construct(
        public string $rate,
        public string $currency,
        public string $source,
        public string $type,
        public CarbonImmutable $providerTimestampUtc,
        public string $providerName,
    ) {}
}
