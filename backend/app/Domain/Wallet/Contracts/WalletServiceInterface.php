<?php

declare(strict_types=1);

namespace App\Domain\Wallet\Contracts;

use App\Domain\Wallet\Data\WalletData;
use App\Models\User;

interface WalletServiceInterface
{
    public function getWallet(User $user): WalletData;

    public function deductBalance(User $user, string $amount): void;

    public function addBalance(User $user, string $amount): void;

    public function lockAsset(User $user, string $symbol, string $amount): void;

    public function unlockAsset(User $user, string $symbol, string $amount): void;

    public function deductAsset(User $user, string $symbol, string $amount): void;

    public function addAsset(User $user, string $symbol, string $amount): void;

    public function transferAsset(User $from, User $to, string $symbol, string $amount): void;

    public function hasBalance(User $user, string $amount): bool;

    public function hasAsset(User $user, string $symbol, string $amount): bool;
}
