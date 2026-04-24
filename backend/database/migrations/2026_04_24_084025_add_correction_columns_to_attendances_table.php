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
            if (!Schema::hasColumn('attendances', 'correction_status')) {
                $table->enum('correction_status', ['pending', 'verified', 'rejected'])->nullable()->after('status');
            }
            if (!Schema::hasColumn('attendances', 'correction_reason')) {
                $table->string('correction_reason')->nullable()->after('correction_status');
            }
            if (!Schema::hasColumn('attendances', 'correction_verified')) {
                $table->boolean('correction_verified')->default(false)->after('correction_reason');
            }
            if (!Schema::hasColumn('attendances', 'corrected_at')) {
                $table->timestamp('corrected_at')->nullable()->after('correction_verified');
            }
            if (!Schema::hasColumn('attendances', 'corrected_by_user_id')) {
                $table->unsignedBigInteger('corrected_by_user_id')->nullable()->after('corrected_at');
            }
            if (!Schema::hasColumn('attendances', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('notes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'correction_status', 
                'correction_reason', 
                'correction_verified', 
                'corrected_at', 
                'corrected_by_user_id',
                'admin_notes'
            ]);
        });
    }
};
