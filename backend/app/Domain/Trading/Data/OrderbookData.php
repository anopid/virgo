<?php

declare(strict_types=1);

namespace App\Domain\Trading\Data;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

final class OrderbookData extends Data
{
    /**
     * @param  DataCollection<int, OrderbookEntryData>  $bids
     * @param  DataCollection<int, OrderbookEntryData>  $asks
     */
    public function __construct(
        public readonly string $symbol,

        #[DataCollectionOf(OrderbookEntryData::class)]
        public readonly DataCollection $bids,

        #[DataCollectionOf(OrderbookEntryData::class)]
        public readonly DataCollection $asks,
    ) {}
}
