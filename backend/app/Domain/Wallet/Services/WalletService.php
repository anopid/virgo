<?php

declare(strict_types=1);

namespace App\Domain\Wallet\Services;

use App\Domain\Wallet\Contracts\WalletServiceInterface;
use App\Domain\Wallet\Data\WalletData;
use App\Domain\Wallet\Exceptions\InsufficientAssetException;
use App\Domain\Wallet\Exceptions\InsufficientBalanceException;
use App\Models\Asset;
use App\Models\User;

final class WalletService implements WalletServiceInterface
{
    public function getWallet(User $user): WalletData
    {
        $user->load('assets');

        return WalletData::fromUser($user);
    }

    public function deductBalance(User $user, string $amount): void
    {
        if (! $this->hasBalance($user, $amount)) {
            throw InsufficientBalanceException::forAmount($amount, $user->balance);
        }

        $user->balance = \bcsub($user->balance, $amount, 8);
        $user->save();
    }

    public function addBalance(User $user, string $amount): void
    {
        $user->balance = \bcadd($user->balance, $amount, 8);
        $user->save();
    }

    public function lockAsset(User $user, string $symbol, string $amount): void
    {
        $asset = $this->getOrCreateAsset($user, $symbol);

        if (! $this->hasAsset($user, $symbol, $amount)) {
            throw InsufficientAssetException::forAmount($symbol, $amount, $asset->amount);
        }

        $asset->amount = \bcsub($asset->amount, $amount, 8);
        $asset->locked_amount = \bcadd($asset->locked_amount, $amount, 8);
        $asset->save();
    }

    public function unlockAsset(User $user, string $symbol, string $amount): void
    {
        $asset = $this->getOrCreateAsset($user, $symbol);

        $asset->locked_amount = \bcsub($asset->locked_amount, $amount, 8);
        $asset->amount = \bcadd($asset->amount, $amount, 8);
        $asset->save();
    }

    public function deductAsset(User $user, string $symbol, string $amount): void
    {
        $asset = $this->getOrCreateAsset($user, $symbol);

        if (! $this->hasAsset($user, $symbol, $amount)) {
            throw InsufficientAssetException::forAmount($symbol, $amount, $asset->amount);
        }

        $asset->amount = \bcsub($asset->amount, $amount, 8);
        $asset->save();
    }

    public function addAsset(User $user, string $symbol, string $amount): void
    {
        $asset = $this->getOrCreateAsset($user, $symbol);

        $asset->amount = \bcadd($asset->amount, $amount, 8);
        $asset->save();
    }

    public function transferAsset(User $from, User $to, string $symbol, string $amount): void
    {
        $toAsset = $this->getOrCreateAsset($to, $symbol);
        $toAsset->amount = \bcadd($toAsset->amount, $amount, 8);
        $toAsset->save();
    }

    public function hasBalance(User $user, string $amount): bool
    {
        return \bccomp($user->balance, $amount, 8) >= 0;
    }

    public function hasAsset(User $user, string $symbol, string $amount): bool
    {
        $asset = $user->assets()->where('symbol', $symbol)->first();

        return $asset && \bccomp($asset->amount, $amount, 8) >= 0;
    }

    private function getOrCreateAsset(User $user, string $symbol): Asset
    {
        return $user->assets()->firstOrCreate(
            ['symbol' => $symbol],
            ['amount' => '0.00000000', 'locked_amount' => '0.00000000']
        );
    }
}
