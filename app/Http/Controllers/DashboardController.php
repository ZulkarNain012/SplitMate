<?php

namespace App\Http\Controllers;

use App\Interfaces\DashboardServiceInterface;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardServiceInterface $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        $data = $this->dashboardService->getDashboardData();

        return view('dashboard.index', $data);
    }
}