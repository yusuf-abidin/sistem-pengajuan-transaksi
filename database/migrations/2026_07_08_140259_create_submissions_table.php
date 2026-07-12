<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('submission_number')->unique();
            $table->timestamp('submission_date')->nullable();
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->enum('status', [
                'draft',
                'submitted',
                'waiting_spv',
                'waiting_manager',
                'waiting_director',
                'waiting_finance',
                'paid',
                'rejected'
            ]);
            $table->foreignId('current_approver_role_id')
                ->nullable()
                ->constrained('roles')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
