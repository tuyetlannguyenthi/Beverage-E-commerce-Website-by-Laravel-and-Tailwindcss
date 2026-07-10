<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds 4 price snapshot columns to orderdetail for historical revenue accuracy.
     */
    public function up(): void
    {
        Schema::table('orderdetail', function (Blueprint $table) {
            if (!Schema::hasColumn('orderdetail', 'cost_at_purchase')) {
                $table->double('cost_at_purchase')->nullable()->after('meta')
                      ->comment('Giá vốn nhập kho tại thời điểm mua (lấy từ products.price_cost hoặc variant.price_cost)');
            }
            if (!Schema::hasColumn('orderdetail', 'price_at_purchase')) {
                $table->double('price_at_purchase')->nullable()->after('cost_at_purchase')
                      ->comment('Giá bán niêm yết tại thời điểm mua (lấy từ products.price_buy hoặc variant.price_buy)');
            }
            if (!Schema::hasColumn('orderdetail', 'sale_price_at_purchase')) {
                $table->double('sale_price_at_purchase')->nullable()->after('price_at_purchase')
                      ->comment('Giá sale tại thời điểm mua (lấy từ products.price_sale hoặc variant.price_sale, NULL nếu không có sale)');
            }
            if (!Schema::hasColumn('orderdetail', 'final_price')) {
                $table->double('final_price')->nullable()->after('sale_price_at_purchase')
                      ->comment('Giá thực tế áp dụng: sale_price_at_purchase nếu có, ngược lại là price_at_purchase');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orderdetail', function (Blueprint $table) {
            $cols = ['cost_at_purchase', 'price_at_purchase', 'sale_price_at_purchase', 'final_price'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('orderdetail', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
