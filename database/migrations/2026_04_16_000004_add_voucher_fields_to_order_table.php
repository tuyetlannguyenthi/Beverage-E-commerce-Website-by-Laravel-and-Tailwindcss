<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order', function (Blueprint $table) {
            $table->unsignedBigInteger('voucher_id')->nullable()->after('payment');
            $table->string('voucher_code', 100)->nullable()->after('voucher_id');
            $table->decimal('discount_total', 12, 2)->default(0)->after('voucher_code');
            $table->decimal('shipping_discount', 12, 2)->default(0)->after('discount_total');
            $table->boolean('free_shipping')->default(false)->after('shipping_discount');
            $table->unsignedBigInteger('gift_product_id')->nullable()->after('free_shipping');
            $table->text('voucher_note')->nullable()->after('gift_product_id');

            $table->foreign('voucher_id')->references('id')->on('vouchers')->nullOnDelete();
            $table->foreign('gift_product_id')->references('id')->on('products')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('order', function (Blueprint $table) {
            $table->dropForeign(['voucher_id']);
            $table->dropForeign(['gift_product_id']);
            $table->dropColumn(['voucher_id', 'voucher_code', 'discount_total', 'shipping_discount', 'free_shipping', 'gift_product_id', 'voucher_note']);
        });
    }
};
