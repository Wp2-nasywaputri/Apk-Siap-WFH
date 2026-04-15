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
        'event_type',
        'raw_data',
    ];

    protected $casts = [
        'datetime' => 'datetime',
        'event_type' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
