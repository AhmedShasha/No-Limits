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
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('flash_sale_id')->nullable()->after('type');
            $table->foreign('flash_sale_id')->references('id')->on('flash_sales');
            $table->enum('flash_sale_discount_type', ['fixed_amount', 'percentage'])->after('type')->nullable();
            $table->decimal('flash_sale_discount_amount', 10, 2)->after('type')->nullable();
            $table->datetime('flash_sale_start')->after('type')->nullable();
            $table->datetime('flash_sale_end')->after('type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['flash_sale_id']);
            $table->dropColumn('flash_sale_id');
            $table->dropColumn('flash_sale_discount_type');
            $table->dropColumn('flash_sale_discount_amount');
            $table->dropColumn('flash_sale_start');
            $table->dropColumn('flash_sale_end');
        });
    }
};
