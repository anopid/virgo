<?php

declare(strict_types=1);

namespace App\Domain\Wallet\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

final class InsufficientBalanceException extends Exception
{
    public static function forAmount(string $required, string $available): self
    {
        return new self(
            "Insufficient USD balance. Required: \${$required}, Available: \${$available}"
        );
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], 422);
    }
}
