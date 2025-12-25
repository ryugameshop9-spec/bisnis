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
            $table->string('store_logo')->nullable();
            $table->string('store_name');
            $table->string('store_description')->nullable();
            $table->string('store_email');
            $table->string('store_phone');
            $table->string('social_facebook')->nullable();
            $table->string('social_tiktok')->nullable();
            $table->string('social_instagram')->nullable();
            $table->string('social_youtube')->nullable();
            $table->boolean('payment_gateway')->default(false); 
            $table->integer('service_fee_midtrans')->default(0);
            $table->boolean('whatsapp_notification')->default(false);
            $table->string('whatsapp_number_notification')->nullable();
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
