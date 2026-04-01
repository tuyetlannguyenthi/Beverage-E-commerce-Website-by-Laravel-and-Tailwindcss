<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public function up(): void
	{
		Schema::table('order', function (Blueprint $table) {
			$table->string('payment', 50)->default('cod')->after('status');
		});

		Schema::table('orderdetail', function (Blueprint $table) {
			$table->string('payment', 50)->default('cod')->after('amount');
		});
	}

	public function down(): void
	{
		Schema::table('order', function (Blueprint $table) {
			$table->dropColumn('payment');
		});

		Schema::table('orderdetail', function (Blueprint $table) {
			$table->dropColumn('payment');
		});
	}
}; 