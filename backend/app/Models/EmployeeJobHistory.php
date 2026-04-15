<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeJobHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'position',
        'work_unit',
        'start_date',
        'end_date',
        'decree_number',
        'decree_path',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

