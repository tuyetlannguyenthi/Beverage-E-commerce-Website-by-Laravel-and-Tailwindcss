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
            if (!Schema::hasColumn('product_variants', 'thumbnail')) {
                $table->string('thumbnail', 1000)->nullable()->after('qty');
            }
        });

        Schema::table('orderdetail', function (Blueprint $table) {
            if (!Schema::hasColumn('orderdetail', 'variant_id')) {
                $table->unsignedInteger('variant_id')->nullable()->after('product_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            if (Schema::hasColumn('product_variants', 'thumbnail')) {
                $table->dropColumn('thumbnail');
            }
        });

        Schema::table('orderdetail', function (Blueprint $table) {
            if (Schema::hasColumn('orderdetail', 'variant_id')) {
                $table->dropColumn('variant_id');
            }
        });
    }
};
