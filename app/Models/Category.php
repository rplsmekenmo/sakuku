<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'type',
        'icon',
        'color',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    // Category Owner
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Category Transactions
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // Category Budgets
    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }
}