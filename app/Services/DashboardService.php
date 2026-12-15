<?php

namespace App\Services;

use App\Interfaces\DashboardServiceInterface;

class DashboardService implements DashboardServiceInterface
{
    public function getDashboardData(): array
    {
        $groups = auth()->user()
            ->groups()
            ->latest()
            ->get();

        return [
            'groups' => $groups
        ];
    }
}