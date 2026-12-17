<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\AdminDashboardServiceInterface;

class DashboardController extends Controller
{
    public function __construct(
        protected AdminDashboardServiceInterface $adminDashboardService
    ) {}

    public function index()
    {
        $statistics = $this->adminDashboardService->getDashboardStatistics();

        $recentUsers = $this->adminDashboardService->getRecentUsers();

        return view('admin.dashboard', array_merge(
            $statistics,
            compact('recentUsers')
        ));
    }
}
