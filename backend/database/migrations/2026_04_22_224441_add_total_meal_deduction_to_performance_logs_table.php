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
        Schema::table('performance_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('performance_logs', 'total_meal_deduction')) {
                $table->decimal('total_meal_deduction', 15, 2)->default(0)->after('deduction');
            }
        });
    }

    public function down(): void
    {
        Schema::table('performance_logs', function (Blueprint $table) {
            if (Schema::hasColumn('performance_logs', 'total_meal_deduction')) {
                $table->dropColumn('total_meal_deduction');
            }
        });
    }
};
