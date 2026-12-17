<?php

namespace App\Interfaces;

interface AdminGroupServiceInterface
{
    public function getGroupStatistics(): array;

    public function getGroups(array $filters);
}
