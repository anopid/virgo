<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Auth\Contracts\AuthServiceInterface;
use App\Domain\Auth\Data\RegisterUserData;
use App\Domain\Auth\Events\UserRegistered;
use App\Models\User;

final class RegisterUserAction
{
    public function __construct(
        private readonly AuthServiceInterface $authService,
    ) {}

    /**
     * @return array{user: User, token: string}
     */
    public function execute(RegisterUserData $data): array
    {
        $user = $this->authService->register($data);
        $token = $this->authService->createToken($user);

        event(new UserRegistered($user));

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
