<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();

            // Budget Owner
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Budget Category (Optional)
            $table->foreignId('category_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Budget Information
            $table->string('name');
            $table->decimal('amount', 15, 2);

            $table->enum('period', [
                'weekly',
                'monthly',
                'yearly'
            ]);

            $table->date('start_date');
            $table->date('end_date')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Indexing
            $table->index(['user_id', 'period']);
            $table->index(['user_id', 'start_date']);
            $table->index(['user_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};