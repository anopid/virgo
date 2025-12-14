<?php

declare(strict_types=1);

namespace App\Domain\Trading\Contracts;

use App\Domain\Trading\Data\PlaceOrderData;
use App\Models\Order;

interface OrderServiceInterface
{
    public function create(PlaceOrderData $data): Order;

    public function cancel(Order $order): Order;

    public function updateFilledAmount(Order $order, string $filledAmount): Order;

    public function markAsFilled(Order $order): Order;

    public function getRemainingAmount(Order $order): string;
}
