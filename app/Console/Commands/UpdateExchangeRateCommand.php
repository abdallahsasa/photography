<?php

namespace App\Console\Commands;

use App\Services\ExchangeRateService;
use Illuminate\Console\Command;

class UpdateExchangeRateCommand extends Command
{
    protected $signature = 'exchange-rate:update {--force : Ignore the configured update frequency and fetch immediately when automatic mode is active}';

    protected $description = 'Fetch the latest USD exchange rate from the configured provider when automatic mode is enabled.';

    public function handle(ExchangeRateService $exchangeRateService): int
    {
        $result = $exchangeRateService->runScheduledUpdate((bool) $this->option('force'));

        return match ($result['status']) {
            'updated' => $this->succeed("Exchange rate updated successfully. Effective rate: {$result['rate']} New SYP / USD."),
            'skipped' => $this->succeed("Skipped: {$result['message']}"),
            'locked' => $this->succeed("Skipped: {$result['message']}"),
            default => $this->failWithMessage("Exchange rate update failed: {$result['message']}"),
        };
    }

    private function succeed(string $message): int
    {
        $this->info($message);

        return self::SUCCESS;
    }

    private function failWithMessage(string $message): int
    {
        $this->error($message);

        return self::FAILURE;
    }
}
