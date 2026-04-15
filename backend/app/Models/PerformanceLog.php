<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'month',
        'year',
        'total_late',
        'total_absent',
        'late_count',
        'early_leave_count',
        'missing_attendance_count',
        'alpa_count',
        'deduction',
        'overtime',
        'total_allowance',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
