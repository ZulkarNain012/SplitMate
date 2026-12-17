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
use App\Interfaces\ContactMessageServiceInterface;
use App\Services\ContactMessageService;
use App\Interfaces\AdminUserServiceInterface;
use App\Services\AdminUserService;
use Illuminate\Pagination\Paginator;
use App\Interfaces\AdminGroupServiceInterface;
use App\Services\AdminGroupService;
use App\Interfaces\AdminExpenseServiceInterface;
use App\Services\AdminExpenseService;
use App\Interfaces\AdminSettlementServiceInterface;
use App\Services\AdminSettlementService;
use App\Interfaces\AdminDashboardServiceInterface;
use App\Services\AdminDashboardService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(DashboardServiceInterface::class, DashboardService::class);
        $this->app->bind(GroupServiceInterface::class, GroupService::class);
        $this->app->bind(ExpenseServiceInterface::class, ExpenseService::class);
        $this->app->bind(SettlementServiceInterface::class, SettlementService::class);
        $this->app->bind(ContactMessageServiceInterface::class, ContactMessageService::class);
        $this->app->bind(AdminUserServiceInterface::class, AdminUserService::class);
        $this->app->bind(AdminGroupServiceInterface::class, AdminGroupService::class);
        $this->app->bind(AdminExpenseServiceInterface::class, AdminExpenseService::class);
        $this->app->bind(AdminSettlementServiceInterface::class, AdminSettlementService::class);
        $this->app->bind(AdminDashboardServiceInterface::class, AdminDashboardService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
