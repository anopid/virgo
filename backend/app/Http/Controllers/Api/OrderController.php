<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Domain\Trading\Actions\CancelOrderAction;
use App\Domain\Trading\Actions\PlaceOrderAction;
use App\Domain\Trading\Data\OrderData;
use App\Domain\Trading\Data\PlaceOrderData;
use App\Domain\Trading\Queries\GetUserOrdersQuery;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class OrderController extends Controller
{
    public function index(Request $request, GetUserOrdersQuery $query): JsonResponse
    {
        $orders = $query->execute(
            user: $request->user(),
            symbol: $request->query('symbol'),
            side: $request->query('side'),
            status: $request->query('status') ? (int) $request->query('status') : null,
        );

        return response()->json([
            'orders' => OrderData::collect($orders),
        ]);
    }

    public function store(
        PlaceOrderData $data,
        PlaceOrderAction $action,
        Request $request,
    ): JsonResponse {
        $order = $action->execute($data, $request->user());

        return response()->json([
            'order' => OrderData::fromModel($order),
            'message' => 'Order placed successfully',
        ], 201);
    }

    public function cancel(
        Order $order,
        CancelOrderAction $action,
        Request $request,
    ): JsonResponse {
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $result = $action->execute($order);

        return response()->json([
            'order' => OrderData::fromModel($result),
            'message' => 'Order cancelled successfully',
        ]);
    }
}
