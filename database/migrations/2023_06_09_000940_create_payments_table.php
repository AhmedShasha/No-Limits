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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_id')->unique()->nullable();
            $table->string('transaction_id')->unique()->nullable();
            $table->string('invoice_id')->unique()->nullable();
            $table->string('invoice_url')->unique()->nullable();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnUpdate()->cascadeOnDelete();
            $table->float('amount', 12, 2, true);
            $table->enum('status', ['paid', 'failed', 'pending', 'refund']);
            $table->enum('payment_method', ['card', 'paypal', 'cod', 'cryptocurrency', 'bank', 'wallet'])->default('cod');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
