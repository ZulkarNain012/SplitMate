<?php

namespace App\Services;

use App\Interfaces\ContactMessageServiceInterface;
use App\Models\ContactMessage;

class ContactMessageService implements ContactMessageServiceInterface
{
    public function store(array $data): ContactMessage
    {
        return ContactMessage::create($data);
    }
}
