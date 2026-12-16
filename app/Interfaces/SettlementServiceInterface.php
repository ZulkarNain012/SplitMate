<?php

namespace App\Interfaces;

use App\Models\Settlement;

interface SettlementServiceInterface
{
    public function createSettlement(
        int $groupId,
        array $data
    ): Settlement;
}
