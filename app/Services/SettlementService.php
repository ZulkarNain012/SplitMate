<?php

namespace App\Services;

use App\Interfaces\SettlementServiceInterface;
use App\Models\Group;
use App\Models\Settlement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SettlementService implements SettlementServiceInterface
{
    /**
     * Create a new settlement.
     */
    public function createSettlement(int $groupId, array $data): Settlement
    {
        return DB::transaction(function () use ($groupId, $data) {

            // Check whether logged-in user belongs to this group
            $group = Group::whereKey($groupId)
                ->whereHas('users', function ($query) {
                    $query->where('users.id', Auth::id());
                })
                ->firstOrFail();

            // Check payer and recipient are different
            if ((int) $data['paid_by'] === (int) $data['paid_to']) {
                throw ValidationException::withMessages([
                    'paid_to' => 'Payer and recipient cannot be the same user.',
                ]);
            }

            // Get all group member IDs
            $memberIds = $group->users()
                ->pluck('users.id')
                ->toArray();

            // Validate both users belong to this group
            if (
                !in_array((int) $data['paid_by'], $memberIds) ||
                !in_array((int) $data['paid_to'], $memberIds)
            ) {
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

    /**
     * Delete an existing settlement.
     */
    public function deleteSettlement(int $groupId, int $settlementId): void
    {
        DB::transaction(function () use ($groupId, $settlementId) {

            // Verify logged-in user belongs to this group
            $group = Group::whereKey($groupId)
                ->whereHas('users', function ($query) {
                    $query->where('users.id', Auth::id());
                })
                ->firstOrFail();

            // Find settlement belonging to this group
            $settlement = Settlement::where('group_id', $group->id)
                ->findOrFail($settlementId);

            // Delete settlement
            $settlement->delete();
        });
    }
}
