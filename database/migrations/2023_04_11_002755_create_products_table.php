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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name')->nullable();
            $table->string('code')->nullable()->unique();
            $table->string('feature_image')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('products')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->integer('quantity')->default(0);
            $table->foreignId('brand_id')->constrained('brands')->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->boolean('is_new')->default(false)->nullable();
            $table->boolean('is_visible')->default(false)->nullable();
            $table->boolean('is_best')->default(false)->nullable();
            $table->boolean('is_default')->default(true);
            $table->boolean('can_apply_coupons')->default(true)->nullable();
            $table->boolean('quantity_is_important')->default(false)->nullable();
            $table->longText('description')->nullable();
            $table->enum('type', ['composite', 'simple'])->default('simple');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
