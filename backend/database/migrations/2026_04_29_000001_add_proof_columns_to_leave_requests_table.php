<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('leave_requests', 'proof_path')) {
                $table->string('proof_path')->nullable()->after('description');
            }
            if (! Schema::hasColumn('leave_requests', 'proof_mime')) {
                $table->string('proof_mime')->nullable()->after('proof_path');
            }
            if (! Schema::hasColumn('leave_requests', 'proof_original_name')) {
                $table->string('proof_original_name')->nullable()->after('proof_mime');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $cols = [];
            foreach (['proof_path', 'proof_mime', 'proof_original_name'] as $col) {
                if (Schema::hasColumn('leave_requests', $col)) {
                    $cols[] = $col;
                }
            }
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
