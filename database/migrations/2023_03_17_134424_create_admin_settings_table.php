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
        Schema::create('admin_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('default_locale')->nullable();
            $table->string('default_dir')->nullable();
            $table->string('default_currency')->nullable();
            $table->string('two_factor_authentication_secret')->nullable();
            $table->boolean('allow_two_factor_authentication')->default(false);
            $table->boolean('allow_email_notification')->default(false);
            $table->boolean('allow_sms_notification')->default(false);
            $table->boolean('allow_browser_notification')->default(false);
            $table->boolean('allow_app_notification')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_settings');
    }
};
