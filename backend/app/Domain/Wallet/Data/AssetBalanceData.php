<?php

declare(strict_types=1);

namespace App\Domain\Wallet\Data;

use App\Models\Asset;
use Spatie\LaravelData\Data;

final class AssetBalanceData extends Data
{
    public function __construct(
        public readonly string $symbol,
        public readonly string $amount,
        public readonly string $locked_amount,
    ) {}

    public function totalAmount(): string
    {
        return \bcadd($this->amount, $this->locked_amount, 8);
    }

    public static function fromModel(Asset $asset): self
    {
        return new self(
            symbol: $asset->symbol,
            amount: $asset->amount,
            locked_amount: $asset->locked_amount,
        );
    }
}
