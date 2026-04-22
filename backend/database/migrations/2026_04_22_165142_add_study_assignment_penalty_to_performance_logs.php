<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_logs', function (Blueprint $table) {
            $table->float('study_assignment_penalty')->default(0)->after('unpaid_leave_penalty');
        });
    }

    public function down(): void
    {
        Schema::table('performance_logs', function (Blueprint $table) {
            $table->dropColumn('study_assignment_penalty');
        });
    }
};
