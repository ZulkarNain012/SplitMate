<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Group;
use Illuminate\Database\Eloquent\Relations\HasMany;


#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

        public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class)
                    ->withPivot('role')
                    ->withTimestamps();
    }

    // Expenses paid by this user
    public function paidExpenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'paid_by');
    }

    // Expenses created by this user
    public function createdExpenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'created_by');
    }

    // Expense shares of this user
    public function expenseSplits(): HasMany
    {
        return $this->hasMany(ExpenseSplit::class);
    }

    public function paidSettlements(): HasMany
    {
        return $this->hasMany(Settlement::class, 'paid_by');
    }

    public function receivedSettlements(): HasMany
    {
        return $this->hasMany(Settlement::class, 'paid_to');
    }
}
