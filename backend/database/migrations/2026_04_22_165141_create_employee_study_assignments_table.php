<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_study_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('description')->nullable();
            $table->string('institution_name')->nullable();
            $table->string('major')->nullable();
            $table->string('decree_number')->nullable(); // Nomor SK
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_study_assignments');
    }
};
