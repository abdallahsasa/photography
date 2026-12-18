<?php

namespace App\View\Components;

use App\Services\CurrencyService;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Price extends Component
{
    public ?string $rawOldAmount;
    public ?array $parts;
    public string $numberClass;
    public string $symbolClass;

    public function __construct(
        int|float|string|null $amount = null,
        string $numberClass = '',
        string $symbolClass = '',
    ) {
        $this->numberClass = $numberClass;
        $this->symbolClass = $symbolClass;

        if ($amount === null || $amount === '' || ! is_numeric($amount)) {
            $this->rawOldAmount = null;
            $this->parts = null;

            return;
        }

        $this->rawOldAmount = (string) $amount;
        $this->parts = app(CurrencyService::class)->formatPartsFromOld($this->rawOldAmount);
    }

    public function shouldRender(): bool
    {
        return $this->rawOldAmount !== null && $this->parts !== null;
    }

    public function render(): View|Closure|string
    {
        return view('components.price');
    }
}
