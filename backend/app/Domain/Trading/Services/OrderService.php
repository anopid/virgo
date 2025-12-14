<?php

declare(strict_types=1);

namespace App\Domain\Trading\Services;

use App\Domain\Trading\Contracts\OrderServiceInterface;
use App\Domain\Trading\Data\PlaceOrderData;
use App\Domain\Trading\Enums\OrderStatus;
use App\Models\Order;

final class OrderService implements OrderServiceInterface
{
    public function create(PlaceOrderData $data): Order
    {
        return Order::create([
            'user_id' => $data->userId,
            'symbol' => $data->symbol,
            'side' => $data->side,
            'price' => $data->price,
            'amount' => $data->amount,
            'filled_amount' => '0.00000000',
            'status' => OrderStatus::OPEN,
        ]);
    }

    public function cancel(Order $order): Order
    {
        $order->update(['status' => OrderStatus::CANCELLED]);

        return $order->fresh();
    }

    public function updateFilledAmount(Order $order, string $filledAmount): Order
    {
        $newFilledAmount = \bcadd($order->filled_amount, $filledAmount, 8);
        $order->update(['filled_amount' => $newFilledAmount]);

        if (\bccomp($newFilledAmount, $order->amount, 8) >= 0) {
            $order->update(['status' => OrderStatus::FILLED]);
        }

        return $order->fresh();
    }

    public function markAsFilled(Order $order): Order
    {
        $order->update([
            'filled_amount' => $order->amount,
            'status' => OrderStatus::FILLED,
        ]);

        return $order->fresh();
    }

    public function getRemainingAmount(Order $order): string
    {
        return \bcsub($order->amount, $order->filled_amount, 8);
    }
}
