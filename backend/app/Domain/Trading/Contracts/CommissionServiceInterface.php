<?php

declare(strict_types=1);

namespace App\Domain\Trading\Contracts;

interface CommissionServiceInterface
{
    public function calculate(string $tradeValue): string;

    public function getRate(): string;
}
