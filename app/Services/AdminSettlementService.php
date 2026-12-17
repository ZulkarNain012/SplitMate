<?php

namespace App\Services;

use App\Models\Settlement;
use App\Interfaces\AdminSettlementServiceInterface;

class AdminSettlementService implements AdminSettlementServiceInterface
{
    public function getSettlementStatistics(): array
    {
        return [
            'totalSettlements' => Settlement::count(),

            'totalSettledAmount' => Settlement::sum('amount'),

            'monthlySettlements' => Settlement::where(
                'settlement_date',
                '>=',
                now()->startOfMonth()->toDateString()
            )->count(),

            'totalGroups' => Settlement::distinct('group_id')
                ->count('group_id'),
        ];
    }

    public function getSettlements(array $filters)
    {
        $query = Settlement::with([
            'group',
            'payer',
            'recipient',
        ]);

        // Search by group, payer or recipient
        if (!empty($filters['search'])) {

            $search = trim($filters['search']);

            $query->where(function ($q) use ($search) {

                $q->whereHas('group', function ($groupQuery) use ($search) {
                    $groupQuery->where('name', 'like', "%{$search}%");
                })

                    ->orWhereHas('payer', function ($payerQuery) use ($search) {
                        $payerQuery->where('name', 'like', "%{$search}%");
                    })

                    ->orWhereHas('recipient', function ($recipientQuery) use ($search) {
                        $recipientQuery->where('name', 'like', "%{$search}%");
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

        return $query->paginate(10)->withQueryString();
    }
}
