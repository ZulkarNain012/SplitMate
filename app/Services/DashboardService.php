<?php

namespace App\Services;

use App\Models\Expense;
use App\Interfaces\DashboardServiceInterface;
use App\Interfaces\GroupServiceInterface;

class DashboardService implements DashboardServiceInterface
{
    protected $groupService;

    public function __construct(GroupServiceInterface $groupService)
    {
        $this->groupService = $groupService;
    }

    public function getDashboardData(): array
    {
        $groups = auth()->user()->groups()->latest()->get();

        // Total Expenses
        $totalExpenses = Expense::whereIn(
            'group_id',
            $groups->pluck('id')
        )->count();

        // Calculate User Balances
       $youOwe = 0;
        $youAreOwed = 0;

        foreach ($groups as $group) {

            $groupBalances = $this->groupService->getGroupBalances($group->id);

            foreach ($groupBalances['balances'] as $balance) {

                if ((int) $balance['user_id'] === (int) auth()->id()) {

                    if ($balance['balance'] < 0) {
                        $youOwe += abs($balance['balance']);
                    }

                    if ($balance['balance'] > 0) {
                        $youAreOwed += $balance['balance'];
                    }
                }
            }
        }

        return [
            'groups' => $groups,
            'totalExpenses' => $totalExpenses,
            'youOwe' => $youOwe,
            'youAreOwed' => $youAreOwed,
        ];
    }
}
