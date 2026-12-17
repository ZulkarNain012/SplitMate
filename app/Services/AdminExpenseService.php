<?php

namespace App\Services;

use App\Models\Expense;
use App\Interfaces\AdminExpenseServiceInterface;

class AdminExpenseService implements AdminExpenseServiceInterface
{
    public function getExpenseStatistics(): array
    {
        return [
            'totalExpenses' => Expense::count(),

            'totalExpenseAmount' => Expense::sum('amount'),

            'monthlyExpenses' => Expense::where(
                'expense_date',
                '>=',
                now()->startOfMonth()->toDateString()
            )->count(),

            'totalGroups' => Expense::distinct('group_id')
                ->count('group_id'),
        ];
    }

    public function getExpenses(array $filters)
    {
        $query = Expense::with([
            'group',
            'payer',
            'creator'
        ]);

        // Search by expense title, group or payer
        if (!empty($filters['search'])) {

            $search = trim($filters['search']);

            $query->where(function ($q) use ($search) {

                $q->where('title', 'like', "%{$search}%")

                    ->orWhereHas('group', function ($groupQuery) use ($search) {
                        $groupQuery->where('name', 'like', "%{$search}%");
                    })

                    ->orWhereHas('payer', function ($payerQuery) use ($search) {
                        $payerQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by group
        if (!empty($filters['group_id'])) {
            $query->where('group_id', $filters['group_id']);
        }

        // Sorting
        $sort = $filters['sort'] ?? 'latest';

        if ($sort === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        return $query->paginate(10)->withQueryString();
    }
}
