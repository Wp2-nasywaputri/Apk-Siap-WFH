<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeEducationHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'level',
        'institution_name',
        'major',
        'year_start',
        'year_end',
        'gpa',
        'is_last',
        'certificate_path',
    ];

    protected $casts = [
        'is_last' => 'boolean',
        'gpa' => 'float',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

