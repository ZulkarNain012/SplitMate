<?php

namespace App\Services;

use App\Interfaces\SettlementServiceInterface;
use App\Models\Group;
use App\Models\Settlement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Expense;

class SettlementService implements SettlementServiceInterface
{
    public function createSettlement(int $groupId,array $data): Settlement 
    {

        return DB::transaction(function () use ($groupId, $data) {

            // Check whether logged-in user belongs to this group
            $group = auth()->user()
                ->groups()
                ->where('groups.id', $groupId)
                ->firstOrFail();

            // Check payer and recipient are different
            if ($data['paid_by'] == $data['paid_to']) {
                throw ValidationException::withMessages([
                    'paid_to' => 'Payer and recipient cannot be the same user.',
                ]);
            }

            // Get all group member IDs
            $memberIds = $group->users()->pluck('users.id')->toArray();

            // Validate both users belong to this group
            if (!in_array((int) $data['paid_by'], $memberIds) ||!in_array((int) $data['paid_to'], $memberIds))
            {
                throw ValidationException::withMessages([
                    'paid_to' => 'Both users must belong to this group.',
                ]);
            }

            // Create settlement
            return Settlement::create([
                'group_id' => $groupId,
                'paid_by' => $data['paid_by'],
                'paid_to' => $data['paid_to'],
                'amount' => $data['amount'],
                'settlement_date' => $data['settlement_date'],
                'notes' => $data['notes'] ?? null,
            ]);

        });
    }
}
