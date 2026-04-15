<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePlacementHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'work_unit',
        'position',
        'start_date',
        'end_date',
        'notes',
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

