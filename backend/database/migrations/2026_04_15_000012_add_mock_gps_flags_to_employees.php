<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->boolean('mock_gps_detected')->default(false)->after('device_imei_set_at');
            $table->timestamp('mock_gps_last_at')->nullable()->after('mock_gps_detected');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'mock_gps_detected',
                'mock_gps_last_at',
            ]);
        });
    }
};

