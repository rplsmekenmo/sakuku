<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'type',
        'initial_balance',
        'currency',
        'icon',
        'color',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'initial_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // Wallet Owner
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Wallet Transactions
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // Transactions Received by This Wallet
    public function receivedTransfers(): HasMany
    {
        return $this->hasMany(
            Transaction::class,
            'destination_wallet_id'
        );
    }

    // Calculate Current Wallet Balance
    public function getCurrentBalanceAttribute(): float
    {
        $income = $this->transactions()
            ->where('type', 'income')
            ->sum('amount');

        $expense = $this->transactions()
            ->where('type', 'expense')
            ->sum('amount');

        $transferOut = $this->transactions()
            ->where('type', 'transfer')
            ->sum('amount');

        $transferIn = $this->receivedTransfers()
            ->where('type', 'transfer')
            ->sum('amount');

        return (float) $this->initial_balance
            + $income
            - $expense
            - $transferOut
            + $transferIn;
    }
}
