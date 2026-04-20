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
        'overtime',
        'deduction',
        'total_allowance',
    ];

    protected $casts = [
        'total_late' => 'integer',
        'total_absent' => 'integer',
        'late_count' => 'integer',
        'early_leave_count' => 'integer',
        'missing_attendance_count' => 'integer',
        'alpa_count' => 'integer',
        'overtime' => 'integer',
        'deduction' => 'float',
        'total_allowance' => 'float',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
