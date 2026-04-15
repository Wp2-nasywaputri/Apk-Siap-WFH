<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeViolationHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'violation_type',
        'date',
        'sanction',
        'notes',
        'evidence_path',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

