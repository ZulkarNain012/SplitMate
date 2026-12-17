<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\AdminExpenseServiceInterface;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function __construct(
        protected AdminExpenseServiceInterface $adminExpenseService
    ) {}

    public function index(Request $request)
    {
        $statistics = $this->adminExpenseService->getExpenseStatistics();

        $expenses = $this->adminExpenseService->getExpenses(
            $request->only(['search', 'group_id', 'sort'])
        );

        return view('admin.expenses.index', array_merge(
            $statistics,
            compact('expenses')
        ));
    }
}
