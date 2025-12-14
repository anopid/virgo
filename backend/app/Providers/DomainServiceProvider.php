<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Auth\Contracts\AuthServiceInterface;
use App\Domain\Auth\Services\AuthService;
use App\Domain\Trading\Contracts\CommissionServiceInterface;
use App\Domain\Trading\Contracts\MatchingEngineServiceInterface;
use App\Domain\Trading\Contracts\OrderServiceInterface;
use App\Domain\Trading\Services\CommissionService;
use App\Domain\Trading\Services\MatchingEngineService;
use App\Domain\Trading\Services\OrderService;
use App\Domain\Wallet\Contracts\WalletServiceInterface;
use App\Domain\Wallet\Services\WalletService;
use Illuminate\Support\ServiceProvider;

final class DomainServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $singletons = [
        AuthServiceInterface::class => AuthService::class,
        WalletServiceInterface::class => WalletService::class,
        OrderServiceInterface::class => OrderService::class,
        MatchingEngineServiceInterface::class => MatchingEngineService::class,
    ];

    public function register(): void
    {
        $this->app->singleton(CommissionServiceInterface::class, function ($app) {
            return new CommissionService(
                rate: config('trading.commission_rate', '0.015')
            );
        });
    }

    public function boot(): void
    {
    }
}
