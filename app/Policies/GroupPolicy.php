<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class GroupPolicy
{
    /**
     * Check whether user is a global admin.
     */
    private function isAdmin(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Check whether user is group owner.
     */
    private function isOwner(User $user, Group $group): bool
    {
        return $group->users()
            ->whereKey($user->id)
            ->wherePivot('role', 'owner')
            ->exists();
    }

    /**
     * View group listing.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * View a specific group.
     */
    public function view(User $user, Group $group): bool
    {
        return $this->isAdmin($user)
            || $group->users()->whereKey($user->id)->exists();
    }

    /**
     * Create a group.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Update group.
     */
    public function update(User $user, Group $group): bool
    {
        return $this->isAdmin($user)
            || $this->isOwner($user, $group);
    }

    /**
     * Delete group.
     */
    public function delete(User $user, Group $group): Response|bool
    {
        if ($this->isOwner($user, $group)) {
            return true;
        }

        return Response::deny(
            'Only the group owner can delete this group.'
        );
    }

    /**
     * Add a member to group.
     */
    public function addMember(User $user, Group $group): bool
    {
        return $this->isAdmin($user)
            || $this->isOwner($user, $group);
    }

    /**
     * Remove a member from group.
     */
    public function removeMember(
        User $user,
        Group $group,
        User $member
    ): bool {
        if ($this->isAdmin($user)) {
            return true;
        }

        if (!$this->isOwner($user, $group)) {
            return false;
        }

        // Owner cannot remove themselves through this action.
        if ($user->id === $member->id) {
            return false;
        }

        return $group->users()->whereKey($member->id)
            ->wherePivot('role', 'member')
            ->exists();
    }
}
