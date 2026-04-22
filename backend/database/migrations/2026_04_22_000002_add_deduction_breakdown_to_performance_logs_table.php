<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('performance_logs', 'tl1_count')) {
                $table->unsignedInteger('tl1_count')->default(0)->after('alpa_count');
            }
            if (! Schema::hasColumn('performance_logs', 'tl2_count')) {
                $table->unsignedInteger('tl2_count')->default(0)->after('tl1_count');
            }
            if (! Schema::hasColumn('performance_logs', 'tl3_count')) {
                $table->unsignedInteger('tl3_count')->default(0)->after('tl2_count');
            }
            if (! Schema::hasColumn('performance_logs', 'early_30_count')) {
                $table->unsignedInteger('early_30_count')->default(0)->after('tl3_count');
            }
            if (! Schema::hasColumn('performance_logs', 'early_31_60_count')) {
                $table->unsignedInteger('early_31_60_count')->default(0)->after('early_30_count');
            }
            if (! Schema::hasColumn('performance_logs', 'early_gt_60_count')) {
                $table->unsignedInteger('early_gt_60_count')->default(0)->after('early_31_60_count');
            }
            if (! Schema::hasColumn('performance_logs', 'sick_days')) {
                $table->unsignedInteger('sick_days')->default(0)->after('early_gt_60_count');
            }
            if (! Schema::hasColumn('performance_logs', 'sick_deduction_percent')) {
                $table->decimal('sick_deduction_percent', 6, 2)->default(0)->after('sick_days');
            }
            if (! Schema::hasColumn('performance_logs', 'cuti_ltn_days')) {
                $table->unsignedInteger('cuti_ltn_days')->default(0)->after('sick_deduction_percent');
            }
            if (! Schema::hasColumn('performance_logs', 'cuti_ltn_deduction_percent')) {
                $table->decimal('cuti_ltn_deduction_percent', 6, 2)->default(0)->after('cuti_ltn_days');
            }
        });
    }

    public function down(): void
    {
        Schema::table('performance_logs', function (Blueprint $table) {
            $cols = [
                'cuti_ltn_deduction_percent',
                'cuti_ltn_days',
                'sick_deduction_percent',
                'sick_days',
                'early_gt_60_count',
                'early_31_60_count',
                'early_30_count',
                'tl3_count',
                'tl2_count',
                'tl1_count',
            ];
            $existing = [];
            foreach ($cols as $col) {
                if (Schema::hasColumn('performance_logs', $col)) {
                    $existing[] = $col;
                }
            }
            if ($existing !== []) {
                $table->dropColumn($existing);
            }
        });
    }
};

