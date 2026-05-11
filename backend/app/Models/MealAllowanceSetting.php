<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MealAllowanceSetting extends Model
{
    protected $fillable = [
        'tipe_asn',
        'golongan',
        'amount',
        'overtime_hourly_amount',
        'deductible_statuses',
    ];

    protected $casts = [
        'deductible_statuses' => 'array',
        'amount' => 'float',
        'overtime_hourly_amount' => 'float',
    ];
}
