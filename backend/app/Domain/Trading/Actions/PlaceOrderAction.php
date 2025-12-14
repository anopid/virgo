<?php

declare(strict_types=1);

namespace App\Domain\Trading\Actions;

use App\Domain\Trading\Contracts\OrderServiceInterface;
use App\Domain\Trading\Data\PlaceOrderData;
use App\Domain\Trading\Enums\OrderSide;
use App\Domain\Trading\Events\OrderCreated;
use App\Domain\Trading\Events\OrderbookUpdated;
use App\Domain\Trading\Jobs\MatchOrderJob;
use App\Domain\Wallet\Contracts\WalletServiceInterface;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class PlaceOrderAction
{
    public function __construct(
        private readonly OrderServiceInterface $orderService,
        private readonly WalletServiceInterface $walletService,
    ) {}

    public function execute(PlaceOrderData $data, User $user): Order
    {
        $order = DB::transaction(function () use ($data, $user) {
            if ($data->side === OrderSide::BUY) {
                $this->walletService->deductBalance($user, $data->totalValue());
            } else {
                $this->walletService->lockAsset($user, $data->symbol, $data->amount);
            }

            $order = $this->orderService->create($data->withUserId($user->id));

            event(new OrderCreated($order));
            event(new OrderbookUpdated($data->symbol));

            return $order;
        });

        MatchOrderJob::dispatch($order->id);

        return $order->fresh();
    }
}
