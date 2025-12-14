<?php

declare(strict_types=1);

namespace App\Domain\Trading\Data;

use App\Models\Trade;
use Carbon\Carbon;
use Spatie\LaravelData\Data;

final class TradeData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly int $buy_order_id,
        public readonly int $sell_order_id,
        public readonly string $symbol,
        public readonly string $price,
        public readonly string $amount,
        public readonly string $buyer_fee,
        public readonly string $seller_fee,
        public readonly Carbon $created_at,
    ) {}

    public static function fromModel(Trade $trade): self
    {
        return new self(
            id: $trade->id,
            buy_order_id: $trade->buy_order_id,
            sell_order_id: $trade->sell_order_id,
            symbol: $trade->symbol,
            price: $trade->price,
            amount: $trade->amount,
            buyer_fee: $trade->buyer_fee,
            seller_fee: $trade->seller_fee,
            created_at: $trade->created_at,
        );
    }
}
