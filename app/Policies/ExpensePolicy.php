<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ExpensePolicy
{
    private function isAdmin(User $user): bool
    {
        return $user->role === 'admin';
    }

    private function isGroupMember(User $user, Expense $expense): bool
    {
        return $expense->group
            ->users()
            ->whereKey($user->id)
            ->exists();
    }

    private function isGroupOwner(User $user, Expense $expense): bool
    {
        return $expense->group
            ->users()
            ->whereKey($user->id)
            ->wherePivot('role', 'owner')
            ->exists();
    }

    public function view(User $user, Expense $expense): bool
    {
        return $this->isAdmin($user)
            || $this->isGroupMember($user, $expense);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Expense $expense): bool
    {
        return $this->isAdmin($user)
            || $this->isGroupOwner($user, $expense)
            || $expense->created_by === $user->id;
    }

    public function delete(User $user, Expense $expense): Response|bool
    {
        if (
            $this->isAdmin($user)
            || $this->isGroupOwner($user, $expense)
            || $expense->created_by === $user->id
        ) {
            return true;
        }

        return Response::deny(
            'You do not have permission to delete this expense.'
        );
    }
}
