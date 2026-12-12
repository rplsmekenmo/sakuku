<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'wallet_id',
        'destination_wallet_id',
        'category_id',
        'type',
        'title',
        'amount',
        'transaction_date',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    // Transaction Owner
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Source Wallet
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    // Destination Wallet (Transfer)
    public function destinationWallet(): BelongsTo
    {
        return $this->belongsTo(
            Wallet::class,
            'destination_wallet_id'
        );
    }

    // Transaction Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}