<?php

namespace App\Interfaces;

use App\Models\Expense;

interface ExpenseServiceInterface
{
    public function createExpense(array $data): Expense;
}