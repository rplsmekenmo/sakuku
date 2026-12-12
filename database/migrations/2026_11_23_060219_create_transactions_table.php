<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Transaction Owner
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Wallet Information
            $table->foreignId('wallet_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('destination_wallet_id')
                ->nullable()
                ->constrained('wallets')
                ->restrictOnDelete();

            // Category
            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Transaction Information
            $table->enum('type', [
                'income',
                'expense',
                'transfer'
            ]);

            $table->string('title');
            $table->decimal('amount', 15, 2);

            $table->date('transaction_date');

            $table->text('note')->nullable();

            $table->timestamps();

            // Indexing for Search and Filtering
            $table->index(['user_id', 'type']);
            $table->index(['user_id', 'transaction_date']);
            $table->index(['user_id', 'category_id']);
            $table->index(['user_id', 'wallet_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};