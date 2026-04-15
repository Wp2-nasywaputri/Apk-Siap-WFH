<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FingerprintLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'datetime',
        'device_id',
        'raw_data',
    ];

    protected $casts = [
        'datetime' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

