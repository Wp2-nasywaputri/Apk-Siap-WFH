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
        if (!Schema::hasTable('meal_allowance_settings')) {
            Schema::create('meal_allowance_settings', function (Blueprint $table) {
                $table->id();
                $table->string('tipe_asn')->nullable();
                $table->string('golongan')->nullable();
                $table->decimal('amount', 15, 2)->default(0);
                $table->json('deductible_statuses')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_allowance_settings');
    }
};
