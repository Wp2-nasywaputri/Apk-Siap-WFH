<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meal_allowance_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('meal_allowance_settings', 'overtime_hourly_amount')) {
                $table->decimal('overtime_hourly_amount', 15, 2)->default(0)->after('amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('meal_allowance_settings', function (Blueprint $table) {
            if (Schema::hasColumn('meal_allowance_settings', 'overtime_hourly_amount')) {
                $table->dropColumn('overtime_hourly_amount');
            }
        });
    }
};

