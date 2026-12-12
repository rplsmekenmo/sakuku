<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (empty($user->public_id)) {
                $user->public_id = static::generatePublicId();
            }
        });
    }

    public static function generatePublicId(): string
    {
        do {
            $id = (string) random_int(1000000000, 9999999999);
        } while (static::where('public_id', $id)->exists());

        return $id;
    }

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // User Wallets
    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class);
    }

    // User Transactions
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // User Categories
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    // User Budgets
    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    // User Saving Goals
    public function savingGoals(): HasMany
    {
        return $this->hasMany(SavingGoal::class);
    }

    // Check Admin Role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Check User Role
    public function isUser(): bool
    {
        return $this->role === 'user';
    }
}
