<?php

namespace App\Services;

use App\Interfaces\AdminUserServiceInterface;
use App\Models\User;

class AdminUserService implements AdminUserServiceInterface
{
    /**
     * Get user statistics for admin dashboard.
     */
    public function getUserStatistics(): array
    {
        return [
            'totalUsers' => User::count(),

            'adminUsers' => User::where('role', 'admin')->count(),

            'regularUsers' => User::where('role', 'user')->count(),

            'newUsers' => User::where('created_at', '>=', now()->startOfMonth())
                ->count(),
        ];
    }

    /**
     * Get users with search, role filter, sorting and pagination.
     */
    public function getUsers(array $filters)
    {
        $query = User::query();

        // Search by name or email
        if (!empty($filters['search'])) {

            $search = trim($filters['search']);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if (in_array($filters['role'] ?? '', ['admin', 'user'], true)) {
            $query->where('role', $filters['role']);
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
