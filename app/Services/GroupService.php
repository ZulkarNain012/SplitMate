<?php

namespace App\Services;

use App\Interfaces\GroupServiceInterface;
use App\Models\Group;
use App\Models\User;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GroupService implements GroupServiceInterface
{
    public function createGroup(array $data): Group
    {
        return DB::transaction(function () use ($data) {

            $group = Group::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $group->users()->attach(auth()->id(), [
                'role' => 'owner'
            ]);

            return $group;
        });
    }

    public function getUserGroups()
    {
        return auth()->user()
            ->groups()
            ->latest()
            ->get();
    }

    public function getGroupById(int $id): Group
    {
        return auth()->user()->groups()->with([
            'users',
            'expenses.payer',
            'expenses.splits.user',
            'settlements.payer',
            'settlements.recipient',
        ])->where('groups.id', $id)->firstOrFail();
    }

    public function addMember(int $groupId, string $email): void
    {
        $group = $this->getGroupById($groupId);

        // Find registered user
        $user = User::where('email', $email)->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'No registered user found with this email.',
            ]);
        }

        // Check existing membership in this group
        if ($group->users()->where('users.id', $user->id)->exists()) {
            throw ValidationException::withMessages([
                'email' => 'This user is already a member of this group.',
            ]);
        }

        // Attach user to group
        $group->users()->attach($user->id, [
            'role' => 'member',
        ]);
    }

    public function removeMember(int $groupId, int $userId): void
    {
        $group = $this->getGroupById($groupId);

        $member = $group->users()
            ->where('users.id', $userId)
            ->first();

        if (!$member) {
            throw ValidationException::withMessages([
                'member' => 'This user is not a member of this group.',
            ]);
        }

        if ($member->pivot->role === 'owner') {
            throw ValidationException::withMessages([
                'member' => 'Group owner cannot be removed.',
            ]);
        }

        $group->users()->detach($userId);
    }

    public function getExpenseSummary(Expense $expense): array
    {
        $currentUserId = auth()->id();

        $isPayer = (int) $expense->paid_by === (int) $currentUserId;

        $myShare = (float) $expense->splits
            ->where('user_id', $currentUserId)
            ->sum('share_amount');

        $otherMembersShare = (float) $expense->splits
            ->where('user_id', '!=', $currentUserId)
            ->sum('share_amount');

        return [
            'is_payer' => $isPayer,
            'my_share' => $myShare,
            'other_members_share' => $otherMembersShare,
        ];
    }

    public function getGroupBalances(int $groupId): array
    {
        $group = $this->getGroupById($groupId);

        $balances = [];

        // Initialize current group members
        $users = $group->users;

        // Include historical expense participants
        foreach ($group->expenses as $expense) {

            if ($expense->payer) {
                $users->push($expense->payer);
            }

            foreach ($expense->splits as $split) {
                if ($split->user) {
                    $users->push($split->user);
                }
            }
        }

        // Include historical settlement participants
        foreach ($group->settlements as $settlement) {

            if ($settlement->payer) {
                $users->push($settlement->payer);
            }

            if ($settlement->recipient) {
                $users->push($settlement->recipient);
            }
        }

        // Remove duplicate users and initialize balances
        foreach ($users->filter()->unique('id') as $user) {

            $balances[$user->id] = [
                'user_id' => $user->id,
                'name' => $user->name,
                'balance' => 0,
            ];
        }

        // Calculate expense balances
        foreach ($group->expenses as $expense) {

            // Payer gets credit for full expense
            if (isset($balances[$expense->paid_by])) {
                $balances[$expense->paid_by]['balance'] +=
                    (float) $expense->amount;
            }

            // Each member owes their individual share
            foreach ($expense->splits as $split) {

                if (isset($balances[$split->user_id])) {
                    $balances[$split->user_id]['balance'] -=
                        (float) $split->share_amount;
                }
            }
        }

        // Adjust balances using settlements
        foreach ($group->settlements as $settlement) {

            // Payer's pending amount decreases
            if (isset($balances[$settlement->paid_by])) {
                $balances[$settlement->paid_by]['balance'] +=
                    (float) $settlement->amount;
            }

            // Receiver's pending amount decreases
            if (isset($balances[$settlement->paid_to])) {
                $balances[$settlement->paid_to]['balance'] -=
                    (float) $settlement->amount;
            }
        }

        // Separate creditors and debtors
        $creditors = [];
        $debtors = [];

        foreach ($balances as $balance) {

            $amount = round($balance['balance'], 2);

            if ($amount > 0) {

                $creditors[] = [
                    'user_id' => $balance['user_id'],
                    'name' => $balance['name'],
                    'amount' => $amount,
                ];
            } elseif ($amount < 0) {

                $debtors[] = [
                    'user_id' => $balance['user_id'],
                    'name' => $balance['name'],
                    'amount' => abs($amount),
                ];
            }
        }

        // Simplify who owes whom
        $debts = [];

        $i = 0;
        $j = 0;

        while (isset($debtors[$i]) && isset($creditors[$j])) {

            $amount = round(min(
                $debtors[$i]['amount'],
                $creditors[$j]['amount']
            ), 2);

            $debts[] = [
                'from' => $debtors[$i]['name'],
                'from_id' => $debtors[$i]['user_id'],
                'to' => $creditors[$j]['name'],
                'to_id' => $creditors[$j]['user_id'],
                'amount' => $amount,
            ];

            $debtors[$i]['amount'] = round(
                $debtors[$i]['amount'] - $amount,
                2
            );

            $creditors[$j]['amount'] = round(
                $creditors[$j]['amount'] - $amount,
                2
            );

            if ($debtors[$i]['amount'] <= 0) {
                $i++;
            }

            if ($creditors[$j]['amount'] <= 0) {
                $j++;
            }
        }

        return [
            'balances' => array_values($balances),
            'debts' => $debts,
        ];
    }

    public function deleteGroup(int $groupId): void
    {
        $group = $this->getGroupById($groupId);

        // Only group owner can delete
        if ($group->pivot->role !== 'owner') {
            throw ValidationException::withMessages([
                'group' => 'Only the group owner can delete this group.',
            ]);
        }

        $group->delete();
    }
}
