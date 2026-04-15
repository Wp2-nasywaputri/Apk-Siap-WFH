<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkShift extends Model
{
    use HasFactory;

    protected $fillable = [
        'shift_name',
        'check_in_time',
        'check_out_time',
        'late_tolerance_minutes',
        'overtime_start_time',
    ];

    public function templateDetails()
    {
        return $this->hasMany(ScheduleTemplateDetail::class, 'shift_id');
    }

    public function employeeSchedules()
    {
        return $this->hasMany(EmployeeSchedule::class, 'shift_id');
    }
}

