<?php

declare(strict_types=1);

namespace App\Domain\Auth\Contracts;

use App\Domain\Auth\Data\LoginUserData;
use App\Domain\Auth\Data\RegisterUserData;
use App\Models\User;

interface AuthServiceInterface
{
    public function register(RegisterUserData $data): User;

    public function attempt(LoginUserData $data): ?User;

    public function createToken(User $user): string;

    public function logout(User $user): void;
}
