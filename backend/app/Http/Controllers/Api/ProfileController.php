<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Domain\Auth\Data\AuthenticatedUserData;
use App\Domain\Wallet\Contracts\WalletServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class ProfileController extends Controller
{
    public function __construct(
        private readonly WalletServiceInterface $walletService,
    ) {}

    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $wallet = $this->walletService->getWallet($user);

        return response()->json([
            'user' => AuthenticatedUserData::fromModel($user),
            'wallet' => $wallet,
        ]);
    }
}
