<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('employees', 'base_salary')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('base_salary');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('employees', 'base_salary')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->decimal('base_salary', 14, 2)->nullable()->after('base_allowance');
            });
        }
    }
};

