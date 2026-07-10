<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('product_reviews', 'status')) {
                $table->tinyInteger('status')->default(1)->after('content')
                    ->comment('1=hiển thị, 0=ẩn (kiểm duyệt bởi Admin)');
            }
            if (!Schema::hasColumn('product_reviews', 'admin_reply')) {
                $table->text('admin_reply')->nullable()->after('status')
                    ->comment('Nội dung phản hồi của Admin');
            }
            if (!Schema::hasColumn('product_reviews', 'order_id')) {
                $table->unsignedBigInteger('order_id')->nullable()->after('admin_reply')
                    ->comment('FK → order.id – để ràng buộc đã mua + 1 lần review/đơn');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_reviews', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('product_reviews', 'status')) {
                $cols[] = 'status';
            }
            if (Schema::hasColumn('product_reviews', 'admin_reply')) {
                $cols[] = 'admin_reply';
            }
            if (Schema::hasColumn('product_reviews', 'order_id')) {
                $cols[] = 'order_id';
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
