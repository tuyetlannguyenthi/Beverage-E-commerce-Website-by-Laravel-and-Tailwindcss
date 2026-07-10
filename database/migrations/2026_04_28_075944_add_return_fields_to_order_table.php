<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('order')) {
            Schema::create('order', function (Blueprint $table) {
                $table->id();
                $table->string('code')->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('order', function (Blueprint $table) {
            if (!Schema::hasColumn('order', 'cancel_reason')) {
                $table->text('cancel_reason')->nullable()->after('id');
            }
            if (!Schema::hasColumn('order', 'return_reason')) {
                $table->text('return_reason')->nullable()->after('cancel_reason');
            }
            if (!Schema::hasColumn('order', 'return_type')) {
                $table->string('return_type')->nullable()->after('return_reason'); // 'normal' or 'damaged'
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order', function (Blueprint $table) {
            $table->dropColumn(['return_reason', 'return_type']);
        });
    }
};
