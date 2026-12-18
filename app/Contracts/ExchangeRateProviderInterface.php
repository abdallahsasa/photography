<?php

namespace App\Contracts;

use App\Data\ExchangeRateQuote;
use App\Exceptions\ExchangeRateFetchException;

interface ExchangeRateProviderInterface
{
    /**
     * Fetch the latest USD exchange rate denominated in NEW Syrian Pounds per 1 USD.
     *
     * @throws ExchangeRateFetchException
     */
    public function fetchUsdRate(string $source, string $type): ExchangeRateQuote;

    /**
     * Human-readable provider identifier.
     */
    public function providerName(): string;
}
