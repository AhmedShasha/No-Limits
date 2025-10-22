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
        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('admins')->cascadeOnDelete();
            $table->foreignId('marketer_id')->constrained('admins')->cascadeOnDelete();
            $table->decimal('amount', 8, 2)->nullable();
            $table->string('currency')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->nullable();
            $table->boolean('is_approved_before')->default(false);
            $table->timestamp('payout_at');
            $table->text('note')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('method')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payouts');
    }
};
