<?php

declare(strict_types=1);

namespace App\Domain\Trading\Queries;

use App\Domain\Trading\Enums\OrderSide;
use App\Domain\Trading\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

final class GetUserOrdersQuery
{
    /**
     * @return Collection<int, Order>
     */
    public function execute(
        User $user,
        ?string $symbol = null,
        ?string $side = null,
        ?int $status = null,
    ): Collection {
        $query = Order::query()
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc');

        if ($symbol) {
            $query->where('symbol', $symbol);
        }

        if ($side) {
            $query->where('side', OrderSide::from($side));
        }

        if ($status) {
            $query->where('status', OrderStatus::from($status));
        }

        return $query->get();
    }
}
