<?php

declare(strict_types=1);

namespace App\Domain\Trading\Jobs;

use App\Domain\Trading\Contracts\MatchingEngineServiceInterface;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class MatchOrderJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly int $orderId,
    ) {}

    public function handle(MatchingEngineServiceInterface $matchingEngine): void
    {
        $order = Order::find($this->orderId);

        if (! $order || ! $order->isOpen()) {
            return;
        }

        while ($order->isOpen()) {
            $order->refresh();

            $trade = $matchingEngine->tryMatch($order);

            if (! $trade) {
                break;
            }
        }
    }
}
