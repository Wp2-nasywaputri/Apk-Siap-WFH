<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (! Schema::hasColumn('attendances', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('notes');
            }
            if (! Schema::hasColumn('attendances', 'correction_flag')) {
                $table->string('correction_flag')->nullable()->after('admin_notes');
            }
            if (! Schema::hasColumn('attendances', 'correction_note')) {
                $table->string('correction_note')->nullable()->after('correction_flag');
            }
            if (! Schema::hasColumn('attendances', 'corrected_at')) {
                $table->timestamp('corrected_at')->nullable()->after('correction_note');
            }
            if (! Schema::hasColumn('attendances', 'corrected_by_user_id')) {
                $table->foreignId('corrected_by_user_id')->nullable()->after('corrected_at')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            if (Schema::hasColumn('attendances', 'corrected_by_user_id')) {
                $table->dropConstrainedForeignId('corrected_by_user_id');
            }
            $drop = [];
            foreach (['corrected_at', 'correction_note', 'correction_flag', 'admin_notes'] as $col) {
                if (Schema::hasColumn('attendances', $col)) {
                    $drop[] = $col;
                }
            }
            if ($drop !== []) {
                $table->dropColumn($drop);
            }
        });
    }
};

