<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('selfie_path_out')->nullable()->after('notes');
            $table->decimal('latitude_out', 10, 8)->nullable()->after('longitude');
            $table->decimal('longitude_out', 11, 8)->nullable()->after('latitude_out');
            $table->string('address_out')->nullable()->after('longitude_out');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['selfie_path_out', 'latitude_out', 'longitude_out', 'address_out']);
        });
    }
};
