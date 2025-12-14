<?php

declare(strict_types=1);

namespace App\Domain\Shared\Traits;

trait HasDecimalPrecision
{
    protected int $decimalPrecision = 8;

    public function bcAdd(string $left, string $right): string
    {
        return \bcadd($left, $right, $this->decimalPrecision);
    }

    public function bcSub(string $left, string $right): string
    {
        return \bcsub($left, $right, $this->decimalPrecision);
    }

    public function bcMul(string $left, string $right): string
    {
        return \bcmul($left, $right, $this->decimalPrecision);
    }

    public function bcDiv(string $left, string $right): string
    {
        return \bcdiv($left, $right, $this->decimalPrecision);
    }

    public function bcComp(string $left, string $right): int
    {
        return \bccomp($left, $right, $this->decimalPrecision);
    }

    public function isGreaterThan(string $left, string $right): bool
    {
        return $this->bcComp($left, $right) > 0;
    }

    public function isGreaterThanOrEqual(string $left, string $right): bool
    {
        return $this->bcComp($left, $right) >= 0;
    }

    public function isLessThan(string $left, string $right): bool
    {
        return $this->bcComp($left, $right) < 0;
    }

    public function isLessThanOrEqual(string $left, string $right): bool
    {
        return $this->bcComp($left, $right) <= 0;
    }

    public function isEqual(string $left, string $right): bool
    {
        return $this->bcComp($left, $right) === 0;
    }

    public function isZero(string $value): bool
    {
        return $this->bcComp($value, '0') === 0;
    }

    public function isPositive(string $value): bool
    {
        return $this->bcComp($value, '0') > 0;
    }

    public function min(string $left, string $right): string
    {
        return $this->isLessThan($left, $right) ? $left : $right;
    }
}
