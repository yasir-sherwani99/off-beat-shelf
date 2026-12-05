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
            $table->foreignId('product_id')->nullable();
            $table->string('variant_name')->nullable();
            $table->string('sku')->nullable();
            $table->decimal('weight', 8, 2)->nullable();
            $table->enum('weight_unit', ['g', 'kg', 'mg', 'lb'])->nullable();
            $table->decimal('volume', 8, 2)->nullable();
            $table->enum('volume_unit', ['ml', 'L'])->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('sales_price', 10, 2)->nullable();
            $table->integer('stock_qty')->default(0);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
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
