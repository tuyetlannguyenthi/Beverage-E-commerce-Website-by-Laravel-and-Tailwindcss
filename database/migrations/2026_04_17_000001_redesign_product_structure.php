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
        if (!Schema::hasTable('product_variants')) {
            Schema::create('product_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->string('sku')->nullable();
                $table->string('name')->nullable();
                $table->integer('qty')->default(0);
                $table->decimal('price_buy', 15, 2)->default(0);
                $table->decimal('price_sale', 15, 2)->default(0);
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
            return;
        }

        // Enhance product_variants table with type and volume columns
        Schema::table('product_variants', function (Blueprint $table) {
            // Add type column after product_id if it doesn't exist
            if (!Schema::hasColumn('product_variants', 'type')) {
                $table->string('type')->comment('Loại: Lon, Hộp chai, Cốc, etc')->nullable()->after('product_id');
            }

            // Add volume column if it doesn't exist
            if (!Schema::hasColumn('product_variants', 'volume')) {
                $table->string('volume')->comment('Dung tích: 330ml, 500ml, 1L, etc')->nullable()->after('type');
            }

            // Rename name column to name_old for transition
            if (Schema::hasColumn('product_variants', 'name') && !Schema::hasColumn('product_variants', 'name_old')) {
                // Don't rename, just keep it for now - can be used as fallback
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

