<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Domain\Trading\Queries\GetOrderbookQuery;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class OrderbookController extends Controller
{
    public function show(Request $request, GetOrderbookQuery $query): JsonResponse
    {
        $request->validate([
            'symbol' => 'required|in:BTC,ETH',
        ]);

        $orderbook = $query->execute($request->query('symbol'));

        return response()->json($orderbook);
    }
}
