<?php

namespace App\Interfaces;

use App\Models\Group;

interface GroupServiceInterface
{
    public function createGroup(array $data): Group;

    public function getUserGroups();

    public function getGroupById(int $id): Group;
}