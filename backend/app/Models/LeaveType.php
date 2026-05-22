<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasFactory;

    public const DEFAULT_NAMES = [
        'Sakit',
        'Sakit Karena Keguguran',
        'Izin',
        'Pulang Cepat',
        'Tanpa Keterangan',
        'Masuk Terlambat > 2 Jam',
        'Lupa Absen Masuk',
        'Lupa Absen Pulang',
        'Tidak Terbaca Sistem',
        'Mangkir Absen',
        'Cuti',
        'Cuti Biasa',
        'Cuti Hamil',
        'Cuti Ibadah Haji',
        'Cuti Umroh',
        'Cuti di Luar Tanggungan Negara',
    ];

    protected $fillable = [
        'name',
    ];

    public static function ensureDefaults(): void
    {
        foreach (self::DEFAULT_NAMES as $name) {
            self::firstOrCreate(['name' => $name]);
        }
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }
}
