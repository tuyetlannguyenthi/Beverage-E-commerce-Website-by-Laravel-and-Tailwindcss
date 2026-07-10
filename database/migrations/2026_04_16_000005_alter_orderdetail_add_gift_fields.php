<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orderdetail', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->nullable()->change();
            $table->boolean('is_gift')->default(false)->after('payment');
            $table->text('meta')->nullable()->after('is_gift');
        });
    }

    public function down(): void
    {
        Schema::table('orderdetail', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id')->nullable(false)->change();
            $table->dropColumn(['is_gift', 'meta']);
        });
    }
};
