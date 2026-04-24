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
        // PostgreSQL: Drop the check constraint and update the column
        DB::statement('ALTER TABLE attendances DROP CONSTRAINT IF EXISTS attendances_method_check');
        
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('method')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Re-applying enum constraint if needed, but string is safer
            $table->enum('method', ['fingerprint', 'mobile'])->nullable()->change();
        });
    }
};
