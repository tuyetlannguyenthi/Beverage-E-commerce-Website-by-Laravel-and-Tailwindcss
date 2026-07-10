<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Fix brands table schema issues
     */
    public function up(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            // Make image nullable since it's optional
            $table->string('image', 1000)->nullable()->change();
            
            // Make description nullable since it's optional
            $table->text('description')->nullable()->change();
            
            // Set default for sort_order
            $table->unsignedInteger('sort_order')->default(0)->change();
            
            // Set default for created_by
            $table->unsignedInteger('created_by')->default(1)->change();
            
            // Make updated_by have a default
            $table->unsignedInteger('updated_by')->nullable()->default(1)->change();
            
            // Set default for status
            $table->unsignedInteger('status')->default(1)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->string('image', 1000)->change();
            $table->text('description')->change();
            $table->unsignedInteger('sort_order')->change();
            $table->unsignedInteger('created_by')->change();
            $table->unsignedInteger('updated_by')->nullable()->change();
            $table->unsignedInteger('status')->change();
        });
    }
};
