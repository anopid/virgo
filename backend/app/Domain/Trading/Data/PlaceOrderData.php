<?php

declare(strict_types=1);

namespace App\Domain\Trading\Data;

use App\Domain\Trading\Enums\OrderSide;
use Spatie\LaravelData\Attributes\Validation\GreaterThan;
use Spatie\LaravelData\Attributes\Validation\In;
use Spatie\LaravelData\Attributes\Validation\Numeric;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

final class PlaceOrderData extends Data
{
    public function __construct(
        #[Required, In(['BTC', 'ETH'])]
        public readonly string $symbol,

        #[Required]
        public readonly OrderSide $side,

        #[Required, Numeric, GreaterThan(0)]
        public readonly string $price,

        #[Required, Numeric, GreaterThan(0)]
        public readonly string $amount,

        public readonly ?int $userId = null,
    ) {}

    public function totalValue(): string
    {
        return \bcmul($this->price, $this->amount, 8);
    }

    public function withUserId(int $userId): self
    {
        return new self(
            symbol: $this->symbol,
            side: $this->side,
            price: $this->price,
            amount: $this->amount,
            userId: $userId,
        );
    }
}
