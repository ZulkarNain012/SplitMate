<?php

namespace App\Policies;

use App\Models\Settlement;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SettlementPolicy
{
    private function isAdmin(User $user): bool
    {
        return $user->role === 'admin';
    }

    private function isGroupMember(User $user, Settlement $settlement): bool
    {
        return $settlement->group
            ->users()
            ->whereKey($user->id)
            ->exists();
    }

    private function isGroupOwner(User $user, Settlement $settlement): bool
    {
        return $settlement->group
            ->users()
            ->whereKey($user->id)
            ->wherePivot('role', 'owner')
            ->exists();
    }

    public function view(User $user, Settlement $settlement): bool
    {
        return $this->isAdmin($user)
            || $this->isGroupMember($user, $settlement);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Settlement $settlement): bool
    {
        return $this->isAdmin($user)
            || $this->isGroupOwner($user, $settlement)
            || $settlement->paid_by === $user->id;
    }

    public function delete(User $user, Settlement $settlement): Response|bool
    {
        if (
            $this->isAdmin($user)
            || $this->isGroupOwner($user, $settlement)
            || $settlement->paid_by === $user->id
        ) {
            return true;
        }

        return Response::deny(
            'You do not have permission to delete this settlement.'
        );
    }
}
