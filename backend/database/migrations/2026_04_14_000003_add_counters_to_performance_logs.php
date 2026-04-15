<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_logs', function (Blueprint $table) {
            $table->unsignedInteger('late_count')->default(0)->after('total_late');
            $table->unsignedInteger('early_leave_count')->default(0)->after('late_count');
            $table->unsignedInteger('missing_attendance_count')->default(0)->after('early_leave_count');
            $table->unsignedInteger('alpa_count')->default(0)->after('missing_attendance_count');
        });
    }

    public function down(): void
    {
        Schema::table('performance_logs', function (Blueprint $table) {
            $table->dropColumn([
                'late_count',
                'early_leave_count',
                'missing_attendance_count',
                'alpa_count',
            ]);
        });
    }
};

