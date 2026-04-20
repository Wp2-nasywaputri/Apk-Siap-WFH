<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $exists = DB::table('leave_types')
            ->whereRaw('upper(name) = ?', ['DINAS LUAR'])
            ->exists();

        if (! $exists) {
            DB::table('leave_types')->insert([
                'name' => 'Dinas Luar',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('leave_types')
            ->whereRaw('upper(name) = ?', ['DINAS LUAR'])
            ->delete();
    }
};

