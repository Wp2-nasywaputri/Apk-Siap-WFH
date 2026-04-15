<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nip',
        'nik',
        'employee_type_id',
        'position',
        'work_unit',
        'phone',
        'email',
        'address',
        'status',
        'join_date',
    ];

    protected $casts = [
        'join_date' => 'date',
    ];

    public function type()
    {
        return $this->belongsTo(EmployeeType::class, 'employee_type_id');
    }

    public function schedules()
    {
        return $this->hasMany(EmployeeSchedule::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function performanceLogs()
    {
        return $this->hasMany(PerformanceLog::class);
    }

    public function locationLogs()
    {
        return $this->hasMany(LocationLog::class);
    }

    public function fingerprintLogs()
    {
        return $this->hasMany(FingerprintLog::class);
    }
}

