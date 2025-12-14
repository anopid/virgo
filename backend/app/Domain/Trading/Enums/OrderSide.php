<?php

declare(strict_types=1);

namespace App\Domain\Trading\Enums;

enum OrderSide: string
{
    case BUY = 'buy';
    case SELL = 'sell';

    public function opposite(): self
    {
        return match ($this) {
            self::BUY => self::SELL,
            self::SELL => self::BUY,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::BUY => 'Buy',
            self::SELL => 'Sell',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BUY => 'green',
            self::SELL => 'red',
        };
    }
}
