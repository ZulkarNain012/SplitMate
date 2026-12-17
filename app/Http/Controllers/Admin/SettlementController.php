<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\AdminSettlementServiceInterface;
use Illuminate\Http\Request;

class SettlementController extends Controller
{
    public function __construct(
        protected AdminSettlementServiceInterface $adminSettlementService
    ) {}

    public function index(Request $request)
    {
        $statistics = $this->adminSettlementService->getSettlementStatistics();

        $settlements = $this->adminSettlementService->getSettlements(
            $request->only(['search', 'sort'])
        );

        return view('admin.settlements.index', array_merge(
            $statistics,
            compact('settlements')
        ));
    }
}
