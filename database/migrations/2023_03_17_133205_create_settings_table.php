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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->text('value');
            $table->string('category');
            $table->boolean('is_visible')->default(true);
            $table->enum('type', ['text', 'textarea', 'number', 'date', 'time', 'checkbox', 'radio', 'select', 'email', 'file', 'tel', 'url', 'password'])->default('text');
            $table->text('additional')->nullable();
            $table->unique(['category', 'key']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
