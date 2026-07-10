<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds price_cost (giá vốn nhập kho) to both products and product_variants tables.
     */
    public function up(): void
    {
        // Add price_cost to products table
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'price_cost')) {
                $table->double('price_cost')->default(0)->after('price_sale')
                      ->comment('Giá vốn/Giá nhập kho hiện tại của lô hàng đang bán');
            }
        });

        // Add price_cost to product_variants table
        Schema::table('product_variants', function (Blueprint $table) {
            if (!Schema::hasColumn('product_variants', 'price_cost')) {
                $table->double('price_cost')->default(0)->after('price_sale')
                      ->comment('Giá vốn/Giá nhập kho của biến thể này');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'price_cost')) {
                $table->dropColumn('price_cost');
            }
        });

        Schema::table('product_variants', function (Blueprint $table) {
            if (Schema::hasColumn('product_variants', 'price_cost')) {
                $table->dropColumn('price_cost');
            }
        });
    }
};
