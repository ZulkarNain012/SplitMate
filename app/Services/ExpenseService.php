<?php

namespace App\Services;

use App\Interfaces\ExpenseServiceInterface;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ExpenseService implements ExpenseServiceInterface
{
    public function createExpense(array $data): Expense
    {
        return DB::transaction(function () use ($data) {

            $group = auth()->user()
                ->groups()
                ->where('groups.id', $data['group_id'])
                ->first();

            if (!$group) {
                throw ValidationException::withMessages([
                    'group_id' => 'You are not a member of this group.'
                ]);
            }

            // Payer must belong to this group
            $payerExists = $group->users()
                ->where('users.id', $data['paid_by'])
                ->exists();

            if (!$payerExists) {
                throw ValidationException::withMessages([
                    'paid_by' => 'Selected payer is not a member of this group.'
                ]);
            }

            // Prepare participating members and their shares
            if ($data['split_type'] === 'equal') {

                $memberIds = array_values(array_unique(
                    array_map('intval', $data['member_ids'])
                ));

                if (empty($memberIds)) {
                    throw ValidationException::withMessages([
                        'member_ids' => 'Select at least one member.'
                    ]);
                }

                $shares = $this->calculateEqualShares(
                    (int) round((float) $data['amount'] * 100),
                    $memberIds
                );

            } else {

                $shares = [];

                foreach ($data['custom_shares'] as $userId => $amount) {
                    $shares[(int) $userId] =
                        (int) round((float) $amount * 100);
                }

                if (empty($shares)) {
                    throw ValidationException::withMessages([
                        'custom_shares' => 'Enter shares for at least one member.'
                    ]);
                }
            }

            // Verify all selected members belong to this group
            $validMemberIds = $group->users()
                ->whereIn('users.id', array_keys($shares))
                ->pluck('users.id')
                ->map(fn ($id) => (int) $id)
                ->all();

            if (count($validMemberIds) !== count($shares)) {
                throw ValidationException::withMessages([
                    'member_ids' => 'One or more selected users are not group members.'
                ]);
            }

            // Validate total split amount
            $totalShares = array_sum($shares);
            $expenseAmount = (int) round((float) $data['amount'] * 100);

            if ($totalShares !== $expenseAmount) {
                throw ValidationException::withMessages([
                    'custom_shares' => 'Total member shares must equal the expense amount.'
                ]);
            }

            // Create expense
            $expense = Expense::create([
                'group_id' => $group->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'amount' => $data['amount'],
                'paid_by' => $data['paid_by'],
                'created_by' => auth()->id(),
                'expense_date' => $data['expense_date'],
                'split_type' => $data['split_type'],
            ]);

            // Save individual member shares
            foreach ($shares as $userId => $shareAmount) {

                $expense->splits()->create([
                    'user_id' => $userId,
                    'share_amount' => number_format(
                        $shareAmount / 100,
                        2,
                        '.',
                        ''
                    ),
                ]);
            }

            return $expense;
        });
    }

    private function calculateEqualShares(int $totalCents, array $memberIds): array
    {
        $memberCount = count($memberIds);

        if ($memberCount === 0) {
            return [];
        }

        $baseShare = intdiv($totalCents, $memberCount);
        $remainder = $totalCents % $memberCount;

        $shares = [];

        foreach ($memberIds as $index => $userId) {
            $shares[$userId] = $baseShare + ($index < $remainder ? 1 : 0);
        }

        return $shares;
    }

    public function deleteExpense(int $groupId, int $expenseId): void
    {
        DB::transaction(function () use ($groupId, $expenseId) {

            // Verify group membership
            $group = auth()->user()
                ->groups()
                ->where('groups.id', $groupId)
                ->firstOrFail();

            // Find expense inside this group
            $expense = $group->expenses()
                ->where('id', $expenseId)
                ->firstOrFail();

            // Only group owner or expense creator can delete
            if (
                $group->pivot->role !== 'owner' &&
                (int) $expense->created_by !== (int) auth()->id()
            ) {
                throw ValidationException::withMessages([
                    'expense' => 'You are not authorized to delete this expense.'
                ]);
            }

            // Delete expense splits first
            $expense->splits()->delete();

            // Delete expense
            $expense->delete();
        });
    }
}