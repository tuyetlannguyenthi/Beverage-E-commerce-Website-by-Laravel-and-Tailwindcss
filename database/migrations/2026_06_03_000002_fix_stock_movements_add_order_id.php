<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Thêm cột order_id vào bảng stock_movements.
     * Tài liệu nghiệp vụ yêu cầu lưu order_id để audit tồn kho theo đơn hàng.
     * Bảng hiện tại thiếu cột này.
     * Dữ liệu cũ: order_id = NULL (chấp nhận vì là dữ liệu lịch sử chưa có thông tin)
     */
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            if (!Schema::hasColumn('stock_movements', 'order_id')) {
                $table->unsignedBigInteger('order_id')->nullable()->after('note')
                      ->comment('Đơn hàng liên quan đến movement này');

                // Foreign key mềm (nullable) - tránh conflict với dữ liệu cũ không có order_id
                $table->foreign('order_id')
                      ->references('id')
                      ->on('order')
                      ->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            if (Schema::hasColumn('stock_movements', 'order_id')) {
                $table->dropForeign(['order_id']);
                $table->dropColumn('order_id');
            }
        });
    }
};
