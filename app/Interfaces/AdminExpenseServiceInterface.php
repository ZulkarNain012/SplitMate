<?php

namespace App\Interfaces;

interface AdminExpenseServiceInterface
{
    public function getExpenseStatistics(): array;

    public function getExpenses(array $filters);
}
