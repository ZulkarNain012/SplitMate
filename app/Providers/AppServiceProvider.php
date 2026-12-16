<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\AuthServiceInterface;
use App\Services\AuthService;
use App\Interfaces\DashboardServiceInterface;
use App\Services\DashboardService;
use App\Interfaces\GroupServiceInterface;
use App\Services\GroupService;
use App\Interfaces\ExpenseServiceInterface;
use App\Services\ExpenseService;
use App\Interfaces\SettlementServiceInterface;
use App\Services\SettlementService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class,AuthService::class);
        $this->app->bind(DashboardServiceInterface::class,DashboardService::class);
        $this->app->bind(GroupServiceInterface::class,GroupService::class);
        $this->app->bind(ExpenseServiceInterface::class,ExpenseService::class);
        $this->app->bind(SettlementServiceInterface::class,SettlementService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
