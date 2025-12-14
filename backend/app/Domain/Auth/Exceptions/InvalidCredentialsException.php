<?php

declare(strict_types=1);

namespace App\Domain\Auth\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

final class InvalidCredentialsException extends Exception
{
    public function __construct()
    {
        parent::__construct('The provided credentials are incorrect.');
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], 401);
    }
}
