<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expense extends Model
{
    protected $fillable = [
        'group_id',
        'title',
        'description',
        'amount',
        'paid_by',
        'created_by',
        'expense_date',
        'split_type',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expense_date' => 'date',
        ];
    }

    // Expense belongs to a Group
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    // User who paid the expense
    public function payer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    // User who created the expense
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Expense splits
    public function splits(): HasMany
    {
        return $this->hasMany(ExpenseSplit::class);
    }
}
