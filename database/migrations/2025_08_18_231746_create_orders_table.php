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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('token')->unique();
            $table->string('order_number')->unique();
            
            // Product Information
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('product_name');
            $table->foreignId('product_variant_id')->constrained()->onDelete('cascade');
            $table->string('product_variant_name')->nullable();
            $table->integer('product_price');
            $table->integer('product_discount')->default(0);
            $table->integer('service_fee_midtrans')->default(0);
            
            // Voucher Information
            $table->foreignId('voucher_id')->nullable()->constrained()->onDelete('set null');
            $table->string('voucher_code')->nullable();
            $table->integer('voucher_discount')->default(0);
            
            // Pricing
            $table->integer('total_amount');
            
            // Customer Information (Guest)
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            
            // Payment Information
            $table->enum('payment_type', ['manual', 'midtrans'])->default('manual');
            $table->text('payment_proof')->nullable()->comment('Upload bukti pembayaran untuk manual');
            
            // Order Status
            $table->enum('status', ['rejected', 'pending_approval', 'approved'])->default('pending_approval');
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');

            $table->dateTime('paid_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['status', 'payment_status']);
            $table->index(['payment_type', 'status']);
            $table->index(['created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
