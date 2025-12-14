<?php

declare(strict_types=1);

namespace App\Domain\Auth\Data;

use App\Models\User;
use Spatie\LaravelData\Data;

final class AuthenticatedUserData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $email,
        public readonly string $balance,
    ) {}

    public static function fromModel(User $user): self
    {
        return new self(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            balance: $user->balance,
        );
    }
}
