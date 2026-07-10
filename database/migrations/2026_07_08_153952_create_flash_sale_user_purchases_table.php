<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flash_sale_user_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flash_sale_product_id')->constrained('flash_sale_products')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id');
            $table->date('campaign_date');
            $table->unsignedBigInteger('slot_id');
            $table->integer('quantity')->default(1);
            $table->timestamp('purchased_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flash_sale_user_purchases');
    }
};
