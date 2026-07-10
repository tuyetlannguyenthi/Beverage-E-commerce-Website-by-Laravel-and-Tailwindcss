<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flash_sale_campaigns', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('slot_id')->constrained('flash_sale_slots')->cascadeOnDelete();
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flash_sale_campaigns');
    }
};
