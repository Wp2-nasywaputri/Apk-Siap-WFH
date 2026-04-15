<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeRankHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'rank',
        'grade',
        'effective_date',
        'decree_number',
        'decree_path',
    ];

    protected $casts = [
        'effective_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

