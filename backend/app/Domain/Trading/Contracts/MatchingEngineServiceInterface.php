<?php

declare(strict_types=1);

namespace App\Domain\Trading\Contracts;

use App\Domain\Trading\Data\TradeData;
use App\Models\Order;

interface MatchingEngineServiceInterface
{
    public function tryMatch(Order $order): ?TradeData;

    public function findMatchingOrder(Order $order): ?Order;
}
