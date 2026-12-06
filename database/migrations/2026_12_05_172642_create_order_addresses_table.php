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
        Schema::create('order_addresses', function (Blueprint $table) {
            $table->id();
             $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->enum('address_type', ['billing', 'shipping']); // billing, shipping

            $table->string('full_name', 150);
            $table->string('phone', 30);

            $table->string('address_line_1', 255);
            $table->string('address_line_2', 255)->nullable();

            $table->string('city', 100);
            $table->string('state', 100)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('country', 100)->default('Pakistan');

            $table->timestamps();

            $table->index(['order_id', 'address_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_addresses');
    }
};
