<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->unique();
            $table->enum('type', ['fixed', 'percent', 'free_shipping', 'gift'])->default('fixed');
            $table->decimal('value', 12, 2)->default(0);
            $table->text('description')->nullable();
            $table->decimal('minimum_order_amount', 12, 2)->default(0);
            $table->unsignedInteger('max_quantity')->default(1);
            $table->unsignedInteger('remaining_quantity')->default(1);
            $table->unsignedInteger('per_user_limit')->default(1);
            $table->unsignedBigInteger('target_category_id')->nullable();
            $table->enum('target_customer_type', ['all', 'new_customer', 'resurrect', 'vip'])->default('all');
            $table->unsignedBigInteger('gift_product_id')->nullable();
            $table->enum('status', ['inactive', 'active'])->default('active');
            $table->dateTime('expires_at')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
