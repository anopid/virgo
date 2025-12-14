<?php

declare(strict_types=1);

namespace App\Domain\Trading\Data;

use Spatie\LaravelData\Data;

final class OrderbookEntryData extends Data
{
    public function __construct(
        public readonly string $price,
        public readonly string $amount,
        public readonly int $order_count,
    ) {}
}
