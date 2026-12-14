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

    // Eager-load aggregated transaction sums to avoid N+1 queries on current_balance
    public function scopeWithBalanceSums($query)
    {
        return $query
            ->withSum(['transactions as income_sum' => fn ($q) => $q->where('type', 'income')], 'amount')
            ->withSum(['transactions as expense_sum' => fn ($q) => $q->where('type', 'expense')], 'amount')
            ->withSum(['transactions as transfer_out_sum' => fn ($q) => $q->where('type', 'transfer')], 'amount')
            ->withSum(['receivedTransfers as transfer_in_sum' => fn ($q) => $q->where('type', 'transfer')], 'amount');
    }

    // Calculate Current Wallet Balance
    public function getCurrentBalanceAttribute(): float
    {
        if (
            array_key_exists('income_sum', $this->attributes) &&
            array_key_exists('expense_sum', $this->attributes) &&
            array_key_exists('transfer_out_sum', $this->attributes) &&
            array_key_exists('transfer_in_sum', $this->attributes)
        ) {
            return (float) $this->initial_balance
                + (float) ($this->attributes['income_sum'] ?? 0)
                - (float) ($this->attributes['expense_sum'] ?? 0)
                - (float) ($this->attributes['transfer_out_sum'] ?? 0)
                + (float) ($this->attributes['transfer_in_sum'] ?? 0);
        }

        $totalsByType = $this->transactions()
            ->selectRaw('type, COALESCE(SUM(amount), 0) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $income = (float) ($totalsByType['income'] ?? 0);
        $expense = (float) ($totalsByType['expense'] ?? 0);
        $transferOut = (float) ($totalsByType['transfer'] ?? 0);

        $transferIn = (float) $this->receivedTransfers()
            ->where('type', 'transfer')
            ->sum('amount');

        return (float) $this->initial_balance
            + $income
            - $expense
            - $transferOut
            + $transferIn;
    }
}
