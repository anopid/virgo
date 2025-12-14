<?php

declare(strict_types=1);

namespace App\Domain\Trading\Exceptions;

use App\Domain\Trading\Enums\OrderStatus;
use Exception;
use Illuminate\Http\JsonResponse;

final class OrderNotCancellableException extends Exception
{
    public static function forStatus(OrderStatus $status): self
    {
        return new self(
            "Cannot cancel order with status: {$status->label()}"
        );
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], 422);
    }
}
