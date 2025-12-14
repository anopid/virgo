<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Domain\Auth\Actions\LoginUserAction;
use App\Domain\Auth\Actions\LogoutUserAction;
use App\Domain\Auth\Actions\RegisterUserAction;
use App\Domain\Auth\Data\AuthenticatedUserData;
use App\Domain\Auth\Data\LoginUserData;
use App\Domain\Auth\Data\RegisterUserData;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AuthController extends Controller
{
    public function register(
        RegisterUserData $data,
        RegisterUserAction $action,
    ): JsonResponse {
        $result = $action->execute($data);

        return response()->json([
            'user' => AuthenticatedUserData::fromModel($result['user']),
            'token' => $result['token'],
            'message' => 'Registration successful',
        ], 201);
    }

    public function login(
        LoginUserData $data,
        LoginUserAction $action,
    ): JsonResponse {
        $result = $action->execute($data);

        return response()->json([
            'user' => AuthenticatedUserData::fromModel($result['user']),
            'token' => $result['token'],
            'message' => 'Login successful',
        ]);
    }

    public function logout(
        Request $request,
        LogoutUserAction $action,
    ): JsonResponse {
        $action->execute($request->user());

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
