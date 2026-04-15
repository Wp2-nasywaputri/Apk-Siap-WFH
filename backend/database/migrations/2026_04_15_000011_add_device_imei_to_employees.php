<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('device_imei')->nullable()->after('home_location_set_at');
            $table->boolean('device_imei_locked')->default(false)->after('device_imei');
            $table->timestamp('device_imei_set_at')->nullable()->after('device_imei_locked');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'device_imei',
                'device_imei_locked',
                'device_imei_set_at',
            ]);
        });
    }
};

