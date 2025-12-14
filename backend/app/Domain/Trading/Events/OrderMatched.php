<?php

declare(strict_types=1);

namespace App\Domain\Trading\Events;

use App\Domain\Trading\Data\OrderData;
use App\Domain\Trading\Data\TradeData;
use App\Domain\Wallet\Data\WalletData;
use App\Models\Order;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class OrderMatched implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public readonly int $userId,
        public readonly TradeData $trade,
        public readonly Order $order,
    ) {}

    /**
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.'.$this->userId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'OrderMatched';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        $user = User::with('assets')->find($this->userId);

        return [
            'trade' => $this->trade,
            'order' => OrderData::fromModel($this->order),
            'balance_update' => WalletData::fromUser($user),
        ];
    }
}
