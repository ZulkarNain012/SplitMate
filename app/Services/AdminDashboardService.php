<?php

namespace App\Services;

use App\Models\User;
use App\Models\Group;
use App\Models\Expense;
use App\Models\Settlement;
use App\Interfaces\AdminDashboardServiceInterface;

class AdminDashboardService implements AdminDashboardServiceInterface
{
    public function getDashboardStatistics(): array
    {
        return [
            'totalUsers' => User::count(),

            'totalGroups' => Group::count(),

            'totalExpenses' => Expense::sum('amount'),

            'totalSettlements' => Settlement::sum('amount'),
        ];
    }

    public function getRecentUsers()
    {
        return User::latest()
            ->take(5)
            ->get();
    }
}
