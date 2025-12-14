<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Auth\Contracts\AuthServiceInterface;
use App\Domain\Auth\Data\LoginUserData;
use App\Domain\Auth\Exceptions\InvalidCredentialsException;
use App\Models\User;

final class LoginUserAction
{
    public function __construct(
        private readonly AuthServiceInterface $authService,
    ) {}

    /**
     * @return array{user: User, token: string}
     *
     * @throws InvalidCredentialsException
     */
    public function execute(LoginUserData $data): array
    {
        $user = $this->authService->attempt($data);

        if (! $user) {
            throw new InvalidCredentialsException();
        }

        $token = $this->authService->createToken($user);

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
