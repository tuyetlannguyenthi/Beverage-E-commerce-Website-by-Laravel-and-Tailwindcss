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
        Schema::table('product_variants', function (Blueprint $table) {
            if (!Schema::hasColumn('product_variants', 'type')) {
                $table->string('type')->comment('Loại: Lon, Hộp chai, Cốc, etc')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('product_variants', 'volume')) {
                $table->string('volume')->comment('Dung tích: 330ml, 500ml, 1L, etc')->nullable()->after('type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            if (Schema::hasColumn('product_variants', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('product_variants', 'volume')) {
                $table->dropColumn('volume');
            }
        });
    }
};
