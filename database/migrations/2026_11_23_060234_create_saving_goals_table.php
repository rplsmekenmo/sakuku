<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saving_goals', function (Blueprint $table) {
            $table->id();

            // Goal Owner
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Goal Information
            $table->string('name');
            $table->text('description')->nullable();

            // Saving Target
            $table->decimal('target_amount', 15, 2);
            $table->decimal('current_amount', 15, 2)->default(0);

            // Target Date
            $table->date('target_date')->nullable();

            // Appearance
            $table->string('icon')->nullable();
            $table->string('color', 20)->nullable();

            // Goal Status
            $table->enum('status', [
                'active',
                'completed',
                'paused'
            ])->default('active');

            $table->timestamps();

            // Indexing
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'target_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saving_goals');
    }
};