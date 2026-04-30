<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'latitude',
        'longitude',
        'address',
        'latitude_out',
        'longitude_out',
        'address_out',
        'method',
        'status',
        'notes',
        'selfie_path_out',
        'admin_notes',
        'correction_flag',
        'correction_note',
        'corrected_at',
        'corrected_by_user_id',
        'wfh_report_path',
        'correction_status',
        'correction_reason',
        'correction_verified',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'corrected_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
