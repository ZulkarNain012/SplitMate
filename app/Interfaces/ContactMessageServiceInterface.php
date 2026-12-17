<?php

namespace App\Interfaces;

use App\Models\ContactMessage;

interface ContactMessageServiceInterface
{
    public function store(array $data): ContactMessage;
}
