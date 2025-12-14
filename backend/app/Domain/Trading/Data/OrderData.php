<?php

declare(strict_types=1);

namespace App\Domain\Trading\Data;

use App\Domain\Trading\Enums\OrderSide;
use App\Domain\Trading\Enums\OrderStatus;
use App\Models\Order;
use Carbon\Carbon;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Lazy;

final class OrderData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $symbol,
        public readonly OrderSide $side,
        public readonly string $price,
        public readonly string $amount,
        public readonly string $filled_amount,
        public readonly OrderStatus $status,
        public readonly Carbon $created_at,
        public readonly Lazy|string|null $total_value = null,
    ) {}

    public static function fromModel(Order $order): self
    {
        return new self(
            id: $order->id,
            symbol: $order->symbol,
            side: $order->side,
            price: $order->price,
            amount: $order->amount,
            filled_amount: $order->filled_amount,
            status: $order->status,
            created_at: $order->created_at,
            total_value: Lazy::create(fn () => \bcmul($order->price, $order->amount, 8)),
        );
    }
}
