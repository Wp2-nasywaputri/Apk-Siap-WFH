<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $now = now();

        $defaults = [
            ['key' => 'tl1_start_minutes', 'value' => '1'],
            ['key' => 'tl1_end_minutes', 'value' => '30'],
            ['key' => 'tl1_penalty_percent', 'value' => '0.5'],
            ['key' => 'tl2_start_minutes', 'value' => '31'],
            ['key' => 'tl2_end_minutes', 'value' => '120'],
            ['key' => 'tl2_penalty_percent', 'value' => '1.25'],
            ['key' => 'tl3_start_minutes', 'value' => '121'],
            ['key' => 'tl3_penalty_percent', 'value' => '2.5'],
        ];

        foreach ($defaults as $row) {
            $exists = DB::table('settings')->where('key', $row['key'])->exists();
            if (! $exists) {
                DB::table('settings')->insert([
                    'key' => $row['key'],
                    'value' => $row['value'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')->whereIn('key', [
            'tl1_start_minutes',
            'tl1_end_minutes',
            'tl1_penalty_percent',
            'tl2_start_minutes',
            'tl2_end_minutes',
            'tl2_penalty_percent',
            'tl3_start_minutes',
            'tl3_penalty_percent',
        ])->delete();
    }
};

