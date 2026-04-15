<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fingerprint_logs', function (Blueprint $table) {
            $table->unsignedTinyInteger('event_type')->nullable()->after('device_id');
        });
    }

    public function down(): void
    {
        Schema::table('fingerprint_logs', function (Blueprint $table) {
            $table->dropColumn('event_type');
        });
    }
};

