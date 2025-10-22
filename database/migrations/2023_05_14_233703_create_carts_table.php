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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['promotion', 'general']);
            $table->foreignId('owner_id')->constrained('admins')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('invoice_number')->unique();
            $table->text('tax')->nullable();
            $table->text('discount')->nullable();
            $table->timestamp('expire_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('usage_count')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
