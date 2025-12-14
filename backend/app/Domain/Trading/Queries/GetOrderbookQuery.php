<?php

declare(strict_types=1);

namespace App\Domain\Trading\Queries;

use App\Domain\Trading\Data\OrderbookData;
use App\Domain\Trading\Data\OrderbookEntryData;
use App\Domain\Trading\Enums\OrderSide;
use App\Domain\Trading\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Collection;
use Spatie\LaravelData\DataCollection;

final class GetOrderbookQuery
{
    public function execute(string $symbol): OrderbookData
    {
        $bids = $this->getAggregatedOrders($symbol, OrderSide::BUY);
        $asks = $this->getAggregatedOrders($symbol, OrderSide::SELL);

        return new OrderbookData(
            symbol: $symbol,
            bids: OrderbookEntryData::collect($bids, DataCollection::class),
            asks: OrderbookEntryData::collect($asks, DataCollection::class),
        );
    }

    /**
     * @return Collection<int, OrderbookEntryData>
     */
    private function getAggregatedOrders(string $symbol, OrderSide $side): Collection
    {
        $orders = Order::query()
            ->where('symbol', $symbol)
            ->where('side', $side)
            ->where('status', OrderStatus::OPEN)
            ->selectRaw('price, SUM(amount - filled_amount) as total_amount, COUNT(*) as order_count')
            ->groupBy('price')
            ->orderBy('price', $side === OrderSide::BUY ? 'desc' : 'asc')
            ->limit(20)
            ->get();

        return $orders->map(fn ($order) => new OrderbookEntryData(
            price: number_format((float) $order->price, 8, '.', ''),
            amount: number_format((float) $order->total_amount, 8, '.', ''),
            order_count: (int) $order->order_count,
        ));
    }
}
