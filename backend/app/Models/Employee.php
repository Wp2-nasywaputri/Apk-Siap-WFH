<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'nip',
        'nik',
        'employee_type_id',
        'sort_order',
        'tipe_asn',
        'schedule_template_id',
        'position',
        'golongan',
        'work_unit',
        'place_of_birth',
        'date_of_birth',
        'gender',
        'religion',
        'marital_status',
        'blood_type',
        'phone',
        'email',
        'address',
        'status',
        'join_date',
        'base_allowance',
        'photo_path',
        'ktp_path',
        'kk_path',
        'npwp_path',
        'bpjs_path',
        'last_education',
        'current_education',
        'contract_start_date',
        'contract_end_date',
        'home_latitude',
        'home_longitude',
        'wfh_whitelist',
        'is_ios_user',
        'home_location_locked',
        'home_location_set_at',
        'device_imei',
        'device_imei_locked',
        'device_imei_set_at',
        'mock_gps_detected',
        'mock_gps_last_at',
    ];

    protected $casts = [
        'join_date' => 'date',
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'date_of_birth' => 'date',
        'base_allowance' => 'float',
        'sort_order' => 'int',
        'home_latitude' => 'float',
        'home_longitude' => 'float',
        'wfh_whitelist' => 'bool',
        'is_ios_user' => 'bool',
        'home_location_locked' => 'bool',
        'home_location_set_at' => 'datetime',
        'device_imei_locked' => 'bool',
        'device_imei_set_at' => 'datetime',
        'mock_gps_detected' => 'bool',
        'mock_gps_last_at' => 'datetime',
    ];

    public static function findForUser(User $user): ?self
    {
        $email = $user->email;

        if (str_ends_with($email, '@wfh.local')) {
            $nip = strstr($email, '@', true);
            if ($nip !== false && $nip !== '') {
                $employee = static::where('nip', $nip)->first();
                if ($employee) {
                    return $employee;
                }
            }
        }

        $employee = static::where('email', $email)->first();
        if ($employee) {
            return $employee;
        }

        $employee = static::where('nip', $email)->first();
        if ($employee) {
            return $employee;
        }

        return null;
    }

    public static function findIdForUser(User $user): ?int
    {
        $employee = static::findForUser($user);

        return $employee?->id;
    }

    public function type()
    {
        return $this->belongsTo(EmployeeType::class, 'employee_type_id');
    }

    public function scheduleTemplate()
    {
        return $this->belongsTo(ScheduleTemplate::class, 'schedule_template_id');
    }

    public function schedules()
    {
        return $this->hasMany(EmployeeSchedule::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function performanceLogs()
    {
        return $this->hasMany(PerformanceLog::class);
    }

    public function locationLogs()
    {
        return $this->hasMany(LocationLog::class);
    }

    public function fingerprintLogs()
    {
        return $this->hasMany(FingerprintLog::class);
    }

    public function educationHistories()
    {
        return $this->hasMany(EmployeeEducationHistory::class);
    }

    public function jobHistories()
    {
        return $this->hasMany(EmployeeJobHistory::class);
    }

    public function rankHistories()
    {
        return $this->hasMany(EmployeeRankHistory::class);
    }

    public function placementHistories()
    {
        return $this->hasMany(EmployeePlacementHistory::class);
    }

    public function trainingHistories()
    {
        return $this->hasMany(EmployeeTrainingHistory::class);
    }

    public function violationHistories()
    {
        return $this->hasMany(EmployeeViolationHistory::class);
    }

    public function childrenBirthCertificates()
    {
        return $this->hasMany(EmployeeChildBirthCertificate::class);
    }

    public function studyAssignments()
    {
        return $this->hasMany(EmployeeStudyAssignment::class);
    }

    public function overtimes()
    {
        return $this->hasMany(EmployeeOvertime::class);
    }

    public function isSecurity(): bool
    {
        $typeName = strtoupper((string) optional($this->type)->name);
        if ($typeName === 'SECURITY') {
            return true;
        }

        $position = strtolower((string) $this->position);
        return str_contains($position, 'satpam') || 
               str_contains($position, 'security') || 
               str_contains($position, 'pengamanan') ||
               str_contains($position, 'penjaga');
    }

    public function isKomisioner(): bool
    {
        $typeName = strtoupper((string) optional($this->type)->name);
        return $typeName === 'KOMISIONER';
    }

    public function isPramubakti(): bool
    {
        $typeName = strtoupper((string) optional($this->type)->name);
        return $typeName === 'PRAMUBAKTI';
    }

    public function isAsn(): bool
    {
        $typeName = strtoupper((string) optional($this->type)->name);
        return $typeName === 'ASN';
    }

    public function isPppk(): bool
    {
        $typeName = strtoupper((string) optional($this->type)->name);
        return $typeName === 'PPPK';
    }

    public function getNormalizedGolongan(): ?string
    {
        $gol = strtoupper($this->golongan ?? '');
        if (empty($gol)) return null;

        // Pattern untuk mengekstrak angka romawi atau angka biasa yang mewakili golongan
        // Contoh: "PNS Gol III/a" -> "III", "PPPK Gol IX" -> "IX", "V" -> "V"
        if (preg_match('/\b(IV|IX|VIII|VII|VI|V|III|II|I|X)\b/', $gol, $matches)) {
            return $matches[1];
        }

        return $gol;
    }
}
