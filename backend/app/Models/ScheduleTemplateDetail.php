<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduleTemplateDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'day_of_week',
        'shift_id',
        'is_wfh',
        'is_off',
    ];

    protected $casts = [
        'is_wfh' => 'boolean',
        'is_off' => 'boolean',
    ];

    public function template()
    {
        return $this->belongsTo(ScheduleTemplate::class, 'template_id');
    }

    public function shift()
    {
        return $this->belongsTo(WorkShift::class, 'shift_id');
    }
}

