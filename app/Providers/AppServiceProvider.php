<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\WalletService;
use App\Services\OrderService;
use App\Services\GameService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(WalletService::class, function ($app) {
            return new WalletService();
        });
        $this->app->singleton(OrderService::class, function ($app) {
            return new OrderService($app->make(WalletService::class));
        });
        $this->app->singleton(GameService::class, function ($app) {
            return new GameService($app->make(WalletService::class), $app->make(\App\Services\PlayFiversService::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
