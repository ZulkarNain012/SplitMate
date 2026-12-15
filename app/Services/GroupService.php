<?php

namespace App\Services;

use App\Interfaces\GroupServiceInterface;
use App\Models\Group;
use Illuminate\Support\Facades\DB;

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
}