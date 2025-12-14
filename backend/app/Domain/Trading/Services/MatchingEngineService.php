<?php

declare(strict_types=1);

namespace App\Domain\Trading\Services;

use App\Domain\Trading\Contracts\CommissionServiceInterface;
use App\Domain\Trading\Contracts\MatchingEngineServiceInterface;
use App\Domain\Trading\Contracts\OrderServiceInterface;
use App\Domain\Trading\Data\TradeData;
use App\Domain\Trading\Enums\OrderSide;
use App\Domain\Trading\Enums\OrderStatus;
use App\Domain\Trading\Events\OrderMatched;
use App\Domain\Trading\Events\OrderbookUpdated;
use App\Domain\Wallet\Contracts\WalletServiceInterface;
use App\Models\Order;
use App\Models\Trade;
use Illuminate\Support\Facades\DB;

final class MatchingEngineService implements MatchingEngineServiceInterface
{
    public function __construct(
        private readonly OrderServiceInterface $orderService,
        private readonly WalletServiceInterface $walletService,
        private readonly CommissionServiceInterface $commissionService,
    ) {}

    public function tryMatch(Order $incomingOrder): ?TradeData
    {
        $matchingOrder = $this->findMatchingOrder($incomingOrder);

        if (! $matchingOrder) {
            return null;
        }

        return DB::transaction(fn () => $this->executeMatch($incomingOrder, $matchingOrder));
    }

    public function findMatchingOrder(Order $order): ?Order
    {
        $query = Order::query()
            ->where('symbol', $order->symbol)
            ->where('side', $order->side->opposite())
            ->where('status', OrderStatus::OPEN)
            ->where('user_id', '!=', $order->user_id);

        if ($order->side === OrderSide::BUY) {
            $query->where('price', '<=', $order->price)
                ->orderBy('price', 'asc')
                ->orderBy('created_at', 'asc');
        } else {
            $query->where('price', '>=', $order->price)
                ->orderBy('price', 'desc')
                ->orderBy('created_at', 'asc');
        }

        return $query->lockForUpdate()->first();
    }

    private function executeMatch(Order $takerOrder, Order $makerOrder): TradeData
    {
        $executionPrice = $makerOrder->price;

        $takerRemaining = $this->orderService->getRemainingAmount($takerOrder);
        $makerRemaining = $this->orderService->getRemainingAmount($makerOrder);

        $tradeAmount = \bccomp($takerRemaining, $makerRemaining, 8) <= 0
            ? $takerRemaining
            : $makerRemaining;

        $tradeValue = \bcmul($executionPrice, $tradeAmount, 8);
        $commission = $this->commissionService->calculate($tradeValue);

        $buyOrder = $takerOrder->side === OrderSide::BUY ? $takerOrder : $makerOrder;
        $sellOrder = $takerOrder->side === OrderSide::SELL ? $takerOrder : $makerOrder;

        $this->walletService->unlockAsset($sellOrder->user, $sellOrder->symbol, $tradeAmount);
        $this->walletService->transferAsset(
            $sellOrder->user,
            $buyOrder->user,
            $sellOrder->symbol,
            $tradeAmount
        );

        $sellerReceives = \bcsub($tradeValue, $commission, 8);
        $this->walletService->addBalance($sellOrder->user, $sellerReceives);

        $this->orderService->updateFilledAmount($takerOrder, $tradeAmount);
        $this->orderService->updateFilledAmount($makerOrder, $tradeAmount);

        $trade = Trade::create([
            'buy_order_id' => $buyOrder->id,
            'sell_order_id' => $sellOrder->id,
            'symbol' => $takerOrder->symbol,
            'price' => $executionPrice,
            'amount' => $tradeAmount,
            'buyer_fee' => '0.00000000',
            'seller_fee' => $commission,
        ]);

        $tradeData = TradeData::fromModel($trade);

        $buyOrder->refresh();
        $sellOrder->refresh();

        event(new OrderMatched($buyOrder->user_id, $tradeData, $buyOrder));
        event(new OrderMatched($sellOrder->user_id, $tradeData, $sellOrder));
        event(new OrderbookUpdated($takerOrder->symbol));

        return $tradeData;
    }
}
