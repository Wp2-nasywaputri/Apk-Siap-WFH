<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeChildBirthCertificate extends Model
{
    use HasFactory;

    protected $table = 'employee_children_birth_certificates';

    protected $fillable = [
        'employee_id',
        'child_name',
        'relationship',
        'birth_date',
        'certificate_path',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
