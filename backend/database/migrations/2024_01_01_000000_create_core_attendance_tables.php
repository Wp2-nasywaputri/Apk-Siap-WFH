<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('work_shifts', function (Blueprint $table) {
            $table->id();
            $table->string('shift_name');
            $table->time('check_in_time');
            $table->time('check_out_time');
            $table->unsignedInteger('late_tolerance_minutes')->default(0);
            $table->time('overtime_start_time')->nullable();
            $table->timestamps();
        });

        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->string('description');
            $table->enum('type', ['national', 'collective_leave', 'local']);
            $table->timestamps();
        });

        Schema::create('schedule_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['ASN', 'NON ASN']);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('leave_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nip')->nullable();
            $table->string('nik');
            $table->foreignId('employee_type_id')->constrained('employee_types');
            $table->string('position')->nullable();
            $table->string('work_unit')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->date('join_date')->nullable();
            $table->timestamps();
            $table->unique('nik');
            $table->unique('nip');
            $table->unique('email');
        });

        Schema::create('schedule_template_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('schedule_templates')->cascadeOnDelete();
            $table->string('day_of_week');
            $table->foreignId('shift_id')->nullable()->constrained('work_shifts')->nullOnDelete();
            $table->boolean('is_wfh')->default(false);
            $table->boolean('is_off')->default(false);
            $table->timestamps();
        });

        Schema::create('employee_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('date');
            $table->foreignId('shift_id')->nullable()->constrained('work_shifts')->nullOnDelete();
            $table->boolean('is_wfh')->default(false);
            $table->enum('status', ['workday', 'off'])->default('workday');
            $table->timestamps();
            $table->unique(['employee_id', 'date']);
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('date');
            $table->dateTime('check_in')->nullable();
            $table->dateTime('check_out')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->enum('method', ['fingerprint', 'mobile'])->nullable();
            $table->enum('status', ['present', 'late', 'absent'])->nullable();
            $table->text('notes')->nullable();
            $table->string('wfh_report_path')->nullable();
            $table->timestamps();
            $table->unique(['employee_id', 'date']);
        });

        Schema::create('fingerprint_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->dateTime('datetime');
            $table->string('device_id')->nullable();
            $table->text('raw_data')->nullable();
            $table->timestamps();
        });

        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('date');
            $table->foreignId('leave_type_id')->constrained('leave_types');
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });

        Schema::create('performance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->unsignedInteger('total_late')->default(0);
            $table->unsignedInteger('total_absent')->default(0);
            $table->decimal('deduction', 12, 2)->default(0);
            $table->unsignedInteger('overtime')->default(0);
            $table->decimal('total_allowance', 12, 2)->default(0);
            $table->timestamps();
            $table->unique(['employee_id', 'month', 'year']);
        });

        Schema::create('location_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->dateTime('datetime');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('location_logs');
        Schema::dropIfExists('performance_logs');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('fingerprint_logs');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('employee_schedules');
        Schema::dropIfExists('schedule_template_details');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('leave_types');
        Schema::dropIfExists('schedule_templates');
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('work_shifts');
        Schema::dropIfExists('employee_types');
    }
};
