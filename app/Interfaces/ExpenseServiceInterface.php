<?php

namespace App\Interfaces;

use App\Models\Expense;

interface ExpenseServiceInterface
{
    public function createExpense(array $data): Expense;
    public function deleteExpense(int $groupId, int $expenseId): void;
}