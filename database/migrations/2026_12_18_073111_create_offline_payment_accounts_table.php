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
        Schema::create('offline_payment_accounts', function (Blueprint $table) {
            $table->id();
            $table->char('currency_code', 3)->index();
            $table->string('title');
            $table->string('bank_code')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_name');
            $table->string('account_number')->nullable();
            $table->string('qr_image_path')->nullable();
            $table->text('instructions_zh_tw')->nullable();
            $table->text('instructions_zh_cn')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offline_payment_accounts');
    }
};
