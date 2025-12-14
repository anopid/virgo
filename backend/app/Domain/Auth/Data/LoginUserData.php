<?php

declare(strict_types=1);

namespace App\Domain\Auth\Data;

use Spatie\LaravelData\Attributes\Validation\Email;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

final class LoginUserData extends Data
{
    public function __construct(
        #[Required, Email]
        public readonly string $email,

        #[Required]
        public readonly string $password,
    ) {}
}
