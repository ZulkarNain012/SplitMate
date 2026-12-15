<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseSplit extends Model
{
    protected $fillable = [
        'expense_id',
        'user_id',
        'share_amount',
    ];

    protected function casts(): array
    {
        return [
            'share_amount' => 'decimal:2',
        ];
    }

    // Split belongs to an Expense
    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    // Split belongs to a User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}