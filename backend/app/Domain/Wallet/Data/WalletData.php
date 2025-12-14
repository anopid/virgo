<?php

declare(strict_types=1);

namespace App\Domain\Wallet\Data;

use App\Models\User;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

final class WalletData extends Data
{
    /**
     * @param  DataCollection<int, AssetBalanceData>  $assets
     */
    public function __construct(
        public readonly int $user_id,
        public readonly string $usd_balance,

        #[DataCollectionOf(AssetBalanceData::class)]
        public readonly DataCollection $assets,
    ) {}

    public static function fromUser(User $user): self
    {
        $assets = $user->assets->map(
            fn ($asset) => AssetBalanceData::fromModel($asset)
        );

        return new self(
            user_id: $user->id,
            usd_balance: $user->balance,
            assets: AssetBalanceData::collect($assets, DataCollection::class),
        );
    }
}
