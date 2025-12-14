<?php

declare(strict_types=1);

namespace App\Domain\Auth\Actions;

use App\Domain\Auth\Contracts\AuthServiceInterface;
use App\Models\User;

final class LogoutUserAction
{
    public function __construct(
        private readonly AuthServiceInterface $authService,
    ) {}

    public function execute(User $user): void
    {
        $this->authService->logout($user);
    }
}
