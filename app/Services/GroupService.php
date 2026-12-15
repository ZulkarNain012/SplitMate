<?php

namespace App\Services;

use App\Interfaces\GroupServiceInterface;
use App\Models\Group;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\user;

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
        return auth()->user()
            ->groups()
            ->where('groups.id', $id)
            ->firstOrFail();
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
}