<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('employees', 'sort_order')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->unsignedInteger('sort_order')->nullable()->after('employee_type_id');
                $table->index('sort_order');
            });
        }

        $exists = DB::table('employee_types')
            ->whereRaw('upper(name) = ?', ['KOMISIONER'])
            ->exists();

        if (! $exists) {
            DB::table('employee_types')->insert([
                'name' => 'KOMISIONER',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $komisioner = DB::table('employee_types')
            ->whereRaw('upper(name) = ?', ['KOMISIONER'])
            ->first();

        if ($komisioner) {
            $fallback = DB::table('employee_types')
                ->whereRaw('upper(name) = ?', ['PRAMUBAKTI'])
                ->first();

            if (! $fallback) {
                $fallback = DB::table('employee_types')->orderBy('id')->first();
            }

            if ($fallback) {
                DB::table('employees')
                    ->where('employee_type_id', $komisioner->id)
                    ->update(['employee_type_id' => $fallback->id]);
            }

            DB::table('employee_types')
                ->where('id', $komisioner->id)
                ->delete();
        }

        if (Schema::hasColumn('employees', 'sort_order')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropIndex(['sort_order']);
                $table->dropColumn('sort_order');
            });
        }
    }
};

