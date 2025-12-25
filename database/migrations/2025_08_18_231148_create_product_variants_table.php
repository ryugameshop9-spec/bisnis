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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('variant_type1')->nullable();
            $table->string('variant_option1')->nullable();
            $table->string('variant_type2')->nullable();
            $table->string('variant_option2')->nullable();
            $table->integer('price');
            $table->integer('discount_price')->nullable();
            $table->string('download_url')->comment('Link download produk digital');
            $table->timestamps();


            // Memastikan kombinasi varian unik untuk setiap produk
            $table->unique(['product_id', 'variant_option1', 'variant_option2'], 'unique_variant_combination');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};