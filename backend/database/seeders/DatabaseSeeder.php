<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Domain\Trading\Enums\OrderSide;
use App\Domain\Trading\Enums\OrderStatus;
use App\Models\Asset;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create User 1: balance = 100,000 USD, BTC = 1.0, ETH = 10.0
        $user1 = User::create([
            'name' => 'John Trader',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'balance' => '100000.00000000',
        ]);

        Asset::create([
            'user_id' => $user1->id,
            'symbol' => 'BTC',
            'amount' => '0.90000000',
            'locked_amount' => '0.10000000',
        ]);

        Asset::create([
            'user_id' => $user1->id,
            'symbol' => 'ETH',
            'amount' => '8.00000000',
            'locked_amount' => '2.00000000',
        ]);

        // Create User 2: balance = 50,000 USD, BTC = 0.5, ETH = 5.0
        $user2 = User::create([
            'name' => 'Jane Investor',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'balance' => '50000.00000000',
        ]);

        Asset::create([
            'user_id' => $user2->id,
            'symbol' => 'BTC',
            'amount' => '0.50000000',
            'locked_amount' => '0.00000000',
        ]);

        Asset::create([
            'user_id' => $user2->id,
            'symbol' => 'ETH',
            'amount' => '5.00000000',
            'locked_amount' => '0.00000000',
        ]);

        // Sample Open Orders
        // User 1 SELL BTC @ 96,000 (0.1 BTC)
        Order::create([
            'user_id' => $user1->id,
            'symbol' => 'BTC',
            'side' => OrderSide::SELL,
            'price' => '96000.00000000',
            'amount' => '0.10000000',
            'filled_amount' => '0.00000000',
            'status' => OrderStatus::OPEN,
        ]);

        // User 1 SELL ETH @ 3,500 (2.0 ETH)
        Order::create([
            'user_id' => $user1->id,
            'symbol' => 'ETH',
            'side' => OrderSide::SELL,
            'price' => '3500.00000000',
            'amount' => '2.00000000',
            'filled_amount' => '0.00000000',
            'status' => OrderStatus::OPEN,
        ]);

        // User 2 BUY BTC @ 94,000 (0.05 BTC) - USD locked: 4,700
        Order::create([
            'user_id' => $user2->id,
            'symbol' => 'BTC',
            'side' => OrderSide::BUY,
            'price' => '94000.00000000',
            'amount' => '0.05000000',
            'filled_amount' => '0.00000000',
            'status' => OrderStatus::OPEN,
        ]);

        // User 2 BUY ETH @ 3,400 (1.0 ETH) - USD locked: 3,400
        Order::create([
            'user_id' => $user2->id,
            'symbol' => 'ETH',
            'side' => OrderSide::BUY,
            'price' => '3400.00000000',
            'amount' => '1.00000000',
            'filled_amount' => '0.00000000',
            'status' => OrderStatus::OPEN,
        ]);

        // Adjust user2 balance to reflect locked USD for open buy orders
        // 50000 - (4700 + 3400) = 41900
        $user2->balance = '41900.00000000';
        $user2->save();
    }
}
