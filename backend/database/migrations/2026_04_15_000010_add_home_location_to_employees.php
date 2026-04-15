<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('home_latitude', 10, 8)->nullable()->after('current_education');
            $table->decimal('home_longitude', 11, 8)->nullable()->after('home_latitude');
            $table->boolean('home_location_locked')->default(false)->after('home_longitude');
            $table->timestamp('home_location_set_at')->nullable()->after('home_location_locked');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'home_latitude',
                'home_longitude',
                'home_location_locked',
                'home_location_set_at',
            ]);
        });
    }
};

