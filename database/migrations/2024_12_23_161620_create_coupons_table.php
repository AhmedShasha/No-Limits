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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->decimal('discount', 8, 2);
            $table->enum('discount_type', ['fixed', 'percentage']);
            $table->integer('usage_limit')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('marketer_id')->nullable();
            $table->decimal('marketer_commission', 8, 2);
            $table->foreign('marketer_id')->references('id')->on('admins')->onDelete('set null');
            $table->boolean('include_all_products')->default(true);
            $table->boolean('include_all_categories')->default(true);
            $table->boolean('apply_with_flash_sale')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
