<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('stock_movements', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $blueprint->foreignId('variant_id')->nullable()->constrained('product_variants')->onDelete('set null');
            $blueprint->enum('type', ['in', 'out', 'adjustment']);
            $blueprint->integer('quantity');
            $blueprint->string('note')->nullable();
            $blueprint->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $blueprint->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_movements');
    }
};
