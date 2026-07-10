<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Thêm cột old_status, new_status, actor vào bảng order_histories.
     * Bảng hiện có cột "status" - sẽ dùng làm new_status và giữ nguyên dữ liệu.
     * Không xóa cột "status" cũ, thêm old_status (nullable) và alias new_status.
     */
    public function up(): void
    {
        Schema::table('order_histories', function (Blueprint $table) {
            // Thêm old_status (trạng thái trước khi thay đổi) - nullable vì dữ liệu cũ chưa có
            if (!Schema::hasColumn('order_histories', 'old_status')) {
                $table->integer('old_status')->nullable()->after('order_id')
                      ->comment('Trạng thái cũ trước khi thay đổi');
            }

            // Thêm new_status (trạng thái mới) - đồng nghĩa với cột status hiện tại
            if (!Schema::hasColumn('order_histories', 'new_status')) {
                $table->integer('new_status')->nullable()->after('old_status')
                      ->comment('Trạng thái mới sau khi thay đổi');
            }

            // Thêm actor (người thao tác: customer/admin) nếu chưa có
            if (!Schema::hasColumn('order_histories', 'actor')) {
                $table->string('actor', 50)->nullable()->after('created_by')
                      ->comment('Người thao tác: customer hoặc admin');
            }
        });

        // Đồng bộ dữ liệu cũ: copy giá trị status sang new_status
        DB::statement('UPDATE order_histories SET new_status = status WHERE new_status IS NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_histories', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('order_histories', 'old_status')) {
                $columns[] = 'old_status';
            }
            if (Schema::hasColumn('order_histories', 'new_status')) {
                $columns[] = 'new_status';
            }
            if (Schema::hasColumn('order_histories', 'actor')) {
                $columns[] = 'actor';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
