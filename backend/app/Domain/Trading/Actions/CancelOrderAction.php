<?php

declare(strict_types=1);

namespace App\Domain\Trading\Actions;

use App\Domain\Trading\Contracts\OrderServiceInterface;
use App\Domain\Trading\Enums\OrderSide;
use App\Domain\Trading\Enums\OrderStatus;
use App\Domain\Trading\Events\OrderCancelled;
use App\Domain\Trading\Events\OrderbookUpdated;
use App\Domain\Trading\Exceptions\OrderNotCancellableException;
use App\Domain\Wallet\Contracts\WalletServiceInterface;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

final class CancelOrderAction
{
    public function __construct(
        private readonly OrderServiceInterface $orderService,
        private readonly WalletServiceInterface $walletService,
    ) {}

    public function execute(Order $order): Order
    {
        if ($order->status !== OrderStatus::OPEN) {
            throw OrderNotCancellableException::forStatus($order->status);
        }

        return DB::transaction(function () use ($order) {
            $remainingAmount = $this->orderService->getRemainingAmount($order);

            if ($order->side === OrderSide::BUY) {
                $refundAmount = \bcmul($order->price, $remainingAmount, 8);
                $this->walletService->addBalance($order->user, $refundAmount);
            } else {
                $this->walletService->unlockAsset(
                    $order->user,
                    $order->symbol,
                    $remainingAmount
                );
            }

            $cancelled = $this->orderService->cancel($order);

            event(new OrderCancelled($cancelled));
            event(new OrderbookUpdated($order->symbol));

            return $cancelled;
        });
    }
}
