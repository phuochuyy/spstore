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
        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('name'); // color, size, material, etc.
            $table->string('value'); // red, large, cotton, etc.
            $table->decimal('price_adjustment', 10, 2)->default(0); // Additional price for this attribute
            $table->integer('stock_quantity')->default(0);
            $table->string('sku_suffix')->nullable(); // Additional SKU identifier
            $table->timestamps();
            
            $table->index('product_id');
            $table->index(['product_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attributes');
    }
};
