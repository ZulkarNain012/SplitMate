<?php

namespace App\Services;

use App\Models\Group;
use App\Models\User;
use App\Models\Expense;
use App\Interfaces\AdminGroupServiceInterface;

class AdminGroupService implements AdminGroupServiceInterface
{
    /**
     * Get group statistics for admin panel.
     */
    public function getGroupStatistics(): array
    {
        return [
            'totalGroups' => Group::count(),

            'totalMembers' => Group::withCount('users')
                ->get()
                ->sum('users_count'),

            'newGroups' => Group::where(
                'created_at',
                '>=',
                now()->startOfMonth()
            )->count(),

            'totalExpenses' => Expense::sum('amount'),
        ];
    }

    /**
     * Get groups with search, sorting and pagination.
     */
    public function getGroups(array $filters)
    {
        $query = Group::with('creator')
            ->withCount('users')
            ->withSum('expenses', 'amount');

        // Search by group name or creator name
        if (!empty($filters['search'])) {

            $search = trim($filters['search']);

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")

                    ->orWhereHas('creator', function ($creatorQuery) use ($search) {

                        $creatorQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Sorting
        $sort = $filters['sort'] ?? 'latest';

        if ($sort === 'oldest') {
            $query->oldest();
        } else {
            $query->latest();
        }

        // Pagination
        return $query->paginate(10)->withQueryString();
    }
}
