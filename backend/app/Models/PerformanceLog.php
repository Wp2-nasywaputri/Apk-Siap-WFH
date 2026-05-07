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
        'tl1_count',
        'tl2_count',
        'tl3_count',
        'early_leave_count',
        'missing_attendance_count',
        'alpa_count',
        'overtime',
        'deduction',
        'total_meal_deduction',
        'total_allowance',
        'tl1_penalty',
        'tl2_penalty',
        'tl3_penalty',
        'early_leave_0_30_penalty',
        'early_leave_31_60_penalty',
        'early_leave_over_60_penalty',
        'forget_attendance_penalty',
        'alpa_penalty',
        'sick_leave_8_15_penalty',
        'sick_leave_16_30_penalty',
        'sick_leave_over_30_penalty',
        'unpaid_leave_penalty',
        'study_assignment_penalty',
    ];

    protected $casts = [
        'total_late' => 'integer',
        'total_absent' => 'integer',
        'late_count' => 'integer',
        'tl1_count' => 'integer',
        'tl2_count' => 'integer',
        'tl3_count' => 'integer',
        'early_leave_count' => 'integer',
        'missing_attendance_count' => 'integer',
        'alpa_count' => 'integer',
        'overtime' => 'integer',
        'deduction' => 'float',
        'total_meal_deduction' => 'float',
        'total_allowance' => 'float',
        'tl1_penalty' => 'float',
        'tl2_penalty' => 'float',
        'tl3_penalty' => 'float',
        'early_leave_0_30_penalty' => 'float',
        'early_leave_31_60_penalty' => 'float',
        'early_leave_over_60_penalty' => 'float',
        'forget_attendance_penalty' => 'float',
        'alpa_penalty' => 'float',
        'sick_leave_8_15_penalty' => 'float',
        'sick_leave_16_30_penalty' => 'float',
        'sick_leave_over_30_penalty' => 'float',
        'unpaid_leave_penalty' => 'float',
        'study_assignment_penalty' => 'float',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
