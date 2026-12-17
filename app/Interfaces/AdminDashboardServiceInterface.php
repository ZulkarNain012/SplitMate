<?php

namespace App\Interfaces;

interface AdminDashboardServiceInterface
{
    public function getDashboardStatistics(): array;

    public function getRecentUsers();
}
