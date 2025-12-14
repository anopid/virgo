<?php

declare(strict_types=1);

namespace App\Domain\Trading\Events;

use App\Domain\Trading\Queries\GetOrderbookQuery;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

final class OrderbookUpdated implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public readonly string $symbol,
    ) {}

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('orderbook.'.$this->symbol),
        ];
    }

    public function broadcastAs(): string
    {
        return 'OrderbookUpdated';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        $query = app(GetOrderbookQuery::class);

        return $query->execute($this->symbol)->toArray();
    }
}
