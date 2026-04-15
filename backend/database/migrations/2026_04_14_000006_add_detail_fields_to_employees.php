<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('place_of_birth')->nullable()->after('work_unit');
            $table->date('date_of_birth')->nullable()->after('place_of_birth');
            $table->string('gender', 20)->nullable()->after('date_of_birth');
            $table->string('religion', 50)->nullable()->after('gender');
            $table->string('marital_status', 50)->nullable()->after('religion');
            $table->string('blood_type', 5)->nullable()->after('marital_status');
            $table->string('photo_path')->nullable()->after('blood_type');
            $table->string('ktp_path')->nullable()->after('photo_path');
            $table->string('kk_path')->nullable()->after('ktp_path');
            $table->string('npwp_path')->nullable()->after('kk_path');
            $table->string('bpjs_path')->nullable()->after('npwp_path');
            $table->string('last_education')->nullable()->after('bpjs_path');
            $table->string('current_education')->nullable()->after('last_education');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'place_of_birth',
                'date_of_birth',
                'gender',
                'religion',
                'marital_status',
                'blood_type',
                'photo_path',
                'ktp_path',
                'kk_path',
                'npwp_path',
                'bpjs_path',
                'last_education',
                'current_education',
            ]);
        });
    }
};

