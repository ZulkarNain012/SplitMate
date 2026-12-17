<?php

namespace App\Interfaces;

interface AdminUserServiceInterface
{
    public function getUserStatistics(): array;

    public function getUsers(array $filters);
}
