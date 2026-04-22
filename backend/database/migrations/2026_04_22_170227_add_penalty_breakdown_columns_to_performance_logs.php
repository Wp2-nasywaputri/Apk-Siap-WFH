<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_logs', function (Blueprint $table) {
            $table->float('tl1_penalty')->default(0)->after('overtime');
            $table->float('tl2_penalty')->default(0)->after('tl1_penalty');
            $table->float('tl3_penalty')->default(0)->after('tl2_penalty');
            $table->float('early_leave_0_30_penalty')->default(0)->after('tl3_penalty');
            $table->float('early_leave_31_60_penalty')->default(0)->after('early_leave_0_30_penalty');
            $table->float('early_leave_over_60_penalty')->default(0)->after('early_leave_31_60_penalty');
            $table->float('forget_attendance_penalty')->default(0)->after('early_leave_over_60_penalty');
            $table->float('alpa_penalty')->default(0)->after('forget_attendance_penalty');
            $table->float('sick_leave_8_15_penalty')->default(0)->after('alpa_penalty');
            $table->float('sick_leave_16_30_penalty')->default(0)->after('sick_leave_8_15_penalty');
            $table->float('sick_leave_over_30_penalty')->default(0)->after('sick_leave_16_30_penalty');
            $table->float('unpaid_leave_penalty')->default(0)->after('sick_leave_over_30_penalty');
        });
    }

    public function down(): void
    {
        Schema::table('performance_logs', function (Blueprint $table) {
            $table->dropColumn([
                'tl1_penalty',
                'tl2_penalty',
                'tl3_penalty',
                'early_leave_0_30_penalty',
                'early_leave_31_60_penalty',
                'early_leave_over_60_penalty',
                'forget_attendance_penalty',
                'alpa_penalty',
                'sick_leave_8_15_penalty',
                'sick_leave_16_30_penalty',
                'sick_leave_over_30_penalty',
                'unpaid_leave_penalty',
            ]);
        });
    }
};
