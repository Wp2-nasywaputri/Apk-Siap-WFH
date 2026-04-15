<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_education_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('level', 10);
            $table->string('institution_name');
            $table->string('major')->nullable();
            $table->integer('year_start')->nullable();
            $table->integer('year_end')->nullable();
            $table->decimal('gpa', 4, 2)->nullable();
            $table->boolean('is_last')->default(false);
            $table->string('certificate_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_education_histories');
    }
};

