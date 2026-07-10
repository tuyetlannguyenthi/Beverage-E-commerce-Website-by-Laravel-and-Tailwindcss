<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		if (!Schema::hasColumn('order', 'payment')) {
			Schema::table('order', function (Blueprint $table) {
				$table->string('payment', 50)->default('cod')->after('status');
			});
		}

		if (!Schema::hasColumn('orderdetail', 'payment')) {
			Schema::table('orderdetail', function (Blueprint $table) {
				$table->string('payment', 50)->default('cod')->after('amount');
			});
		}
	}

	public function down(): void
	{
		if (Schema::hasColumn('order', 'payment')) {
			Schema::table('order', function (Blueprint $table) {
				$table->dropColumn('payment');
			});
		}

		if (Schema::hasColumn('orderdetail', 'payment')) {
			Schema::table('orderdetail', function (Blueprint $table) {
				$table->dropColumn('payment');
			});
		}
	}
}; 