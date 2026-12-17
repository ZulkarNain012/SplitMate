<?php

namespace App\Interfaces;

interface AdminSettlementServiceInterface
{
    public function getSettlementStatistics(): array;

    public function getSettlements(array $filters);
}
