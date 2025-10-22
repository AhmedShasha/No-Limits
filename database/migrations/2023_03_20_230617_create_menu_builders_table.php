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
        Schema::create('menu_builders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('route')->nullable()->default('javascript:void(0)');
            $table->integer('order');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('menu_builders')
            ->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('type', ['backend', 'frontend'])->default('backend');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_builders');
    }
};
