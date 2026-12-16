<?php

namespace App\Interfaces;

use App\Interfaces\GroupServiceInterface;
use App\Models\Group;
use App\Models\User;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

interface GroupServiceInterface
{
    public function createGroup(array $data): Group;

    public function getUserGroups();

    public function getGroupById(int $id): Group;

    public function addMember(int $groupId, string $email): void;
    
    public function removeMember(int $groupId, int $userId): void;

    public function getGroupBalances(int $groupId): array;

    public function getExpenseSummary(Expense $expense): array;

    public function deleteGroup(int $groupId): void;
}