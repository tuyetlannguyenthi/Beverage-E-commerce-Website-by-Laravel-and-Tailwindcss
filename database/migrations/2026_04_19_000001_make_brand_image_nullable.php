<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('brands')) {
            $driver = DB::getDriverName();

            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE `brands` MODIFY `image` VARCHAR(1000) NULL');
            } elseif ($driver === 'sqlite') {
                DB::statement('ALTER TABLE `brands` RENAME TO `brands_old`');
                Schema::create('brands', function (Blueprint $table) {
                    $table->id();
                    $table->string('name', 1000);
                    $table->string('slug', 1000);
                    $table->string('image', 1000)->nullable();
                    $table->text('description');
                    $table->unsignedInteger('sort_order');
                    $table->unsignedInteger('created_by');
                    $table->unsignedInteger('updated_by')->nullable();
                    $table->timestamps();
                    $table->unsignedInteger('status');
                    $table->softDeletes('deleted_at');
                });
                DB::statement('INSERT INTO brands (id, name, slug, image, description, sort_order, created_by, updated_by, created_at, updated_at, status, deleted_at) SELECT id, name, image, slug, description, sort_order, created_by, updated_by, created_at, updated_at, status, deleted_at FROM brands_old');
                Schema::drop('brands_old');
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('brands')) {
            $driver = DB::getDriverName();

            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE `brands` MODIFY `image` VARCHAR(1000) NOT NULL');
            }
        }
    }
};
