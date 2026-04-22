<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite doesn't support changing enum directly easily, but for MySQL/PostgreSQL we can.
        // Given the environment is likely MySQL/PostgreSQL in production, but let's be safe.
        // Actually, let's just use a string for status if it's easier, or use DB::statement for MySQL.
        
        $driver = DB::getDriverName();
        
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE employee_schedules MODIFY COLUMN status ENUM('workday', 'off', 'study_assignment') DEFAULT 'workday'");
        } else {
            // For other drivers (like sqlite), we might need to recreate or just hope it's not strictly enforced
            Schema::table('employee_schedules', function (Blueprint $table) {
                $table->string('status')->default('workday')->change();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE employee_schedules MODIFY COLUMN status ENUM('workday', 'off') DEFAULT 'workday'");
        } else {
            Schema::table('employee_schedules', function (Blueprint $table) {
                $table->enum('status', ['workday', 'off'])->default('workday')->change();
            });
        }
    }
};
