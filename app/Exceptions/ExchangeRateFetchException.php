<?php

namespace App\Exceptions;

use RuntimeException;
use Throwable;

class ExchangeRateFetchException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly bool $isRateLimited = false,
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }
}
