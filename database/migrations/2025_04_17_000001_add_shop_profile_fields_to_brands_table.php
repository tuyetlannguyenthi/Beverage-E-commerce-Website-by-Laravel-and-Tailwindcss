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
        Schema::table('brands', function (Blueprint $table) {
            // Add shop profile fields
            $table->string('banner')->nullable()->after('image')->comment('Shop banner image');
            $table->decimal('rating', 3, 2)->default(0)->after('banner')->comment('Average rating');
            $table->decimal('response_rate', 5, 2)->default(100)->after('rating')->comment('Chat response rate percentage');
            $table->integer('total_reviews')->default(0)->after('response_rate')->comment('Total number of reviews');
            $table->integer('total_products')->default(0)->after('total_reviews')->comment('Total products in shop');
            $table->integer('total_followers')->default(0)->after('total_products')->comment('Total followers');
            $table->timestamp('joined_date')->nullable()->after('total_followers')->comment('Date shop joined platform');
            $table->boolean('is_verified')->default(false)->after('joined_date')->comment('Is shop verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn([
                'banner',
                'rating',
                'response_rate',
                'total_reviews',
                'total_products',
                'total_followers',
                'joined_date',
                'is_verified',
            ]);
        });
    }
};
