<?php

declare(strict_types=1);

namespace App\Domain\Trading\Services;

use App\Domain\Trading\Contracts\CommissionServiceInterface;

final class CommissionService implements CommissionServiceInterface
{
    public function __construct(
        private readonly string $rate = '0.015',
    ) {}

    public function calculate(string $tradeValue): string
    {
        return \bcmul($tradeValue, $this->rate, 8);
    }

    public function getRate(): string
    {
        return $this->rate;
    }
}
