<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Interfaces\ExpenseServiceInterface;
use App\Models\Expense;
use App\Models\Group;

class ExpenseController extends Controller
{
    protected $expenseService;

    public function __construct(ExpenseServiceInterface $expenseService)
    {
        $this->expenseService = $expenseService;
    }

    // Show Add Expense Form
    public function create(int $groupId)
    {
        $group = Group::with('users')->findOrFail($groupId);

        $this->authorize('create', [Expense::class, $group]);

        return view('expenses.partials.create', compact('group'));
    }

    // Store Expense
    public function store(StoreExpenseRequest $request, int $groupId)
    {
        $group = Group::findOrFail($groupId);

        $this->authorize('create', [Expense::class, $group]);

        $data = $request->validated();

        // Ensure submitted group ID matches route group ID
        $data['group_id'] = $groupId;

        $expense = $this->expenseService->createExpense($data);

        $request->session()->flash(
            'success',
            'Expense added successfully!'
        );

        return response()->json([
            'success' => true,
            'message' => 'Expense added successfully!',
            'redirect' => route('groups.show', $groupId)
        ], 201);
    }

    // Delete Expense
    public function destroy(int $groupId, int $expenseId)
    {
        $expense = Expense::where('group_id', $groupId)
            ->findOrFail($expenseId);

        $this->authorize('delete', $expense);

        $this->expenseService->deleteExpense($groupId, $expenseId);

        return response()->json([
            'success' => true,
            'message' => 'Expense deleted successfully!',
            'redirect' => route('groups.show', $groupId)
        ]);
    }
}
