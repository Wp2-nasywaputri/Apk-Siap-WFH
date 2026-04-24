<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Models\LocationLog;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateIncrementalGpsTracking extends Command
{
    protected $signature = 'gps:generate-incremental';
    protected $description = 'Generate 60 GPS dummy points for all whitelisted employees for the current hour';

    public function handle()
    {
        $now = Carbon::now();
        
        // Hanya jalan di hari kerja (Senin-Jumat)
        if ($now->isWeekend()) {
            return;
        }

        // Jam operasional pengecekan: 07:30 - 17:00 (lebih luas sedikit agar aman)
        $currentHour = $now->hour;
        if ($currentHour < 7 || $currentHour > 17) {
            return;
        }

        $employees = Employee::where('wfh_whitelist', true)
            ->where('status', 'active')
            ->get();

        Log::info("GPS Incremental: Starting process for " . $employees->count() . " employees.");

        foreach ($employees as $employee) {
            $this->processEmployee($employee, $now);
        }
    }

    private function processEmployee($employee, Carbon $now)
    {
        if ($employee->home_latitude === null || $employee->home_longitude === null) {
            return;
        }

        $date = $now->toDateString();
        $attendance = \App\Models\Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->first();

        // JIKA BELUM ABSEN MASUK -> SKIP
        if (!$attendance || !$attendance->check_in) {
            return;
        }

        // Tentukan batas akhir pencatatan (maksimal jam 16:00 atau jam pulang asli)
        $workEndTime = $now->copy()->hour(16)->minute(0)->second(0);
        
        // Jika sudah absen pulang, kita tetap boleh mengisi sampai jam pulangnya
        // Tapi jika belum pulang, kita isi sampai 'sekarang' (now)
        $limitTime = $now->copy();
        if ($attendance->check_out) {
            $limitTime = $attendance->check_out;
        }

        // Batasi maksimal sampai jam 16:00
        $end = $limitTime->min($workEndTime)->startOfMinute();

        // Mulai dari absen masuk
        $start = $attendance->check_in->copy()->startOfMinute();

        Log::info("GPS Incremental: Processing {$employee->name} from {$start->toTimeString()} to {$end->toDateTimeString()}");
        
        $this->generatePoints($employee, $start, $end);
    }

    private function generatePoints($employee, $start, $end)
    {
        if ($start->gt($end)) return;

        $uniqueCoords = $this->getDailyUniqueCoords($employee, $start->toDateString());

        $current = $start->copy();
        $count = 0;
        while ($current->lte($end)) {
            // Cek duplikat per menit
            $exists = \App\Models\LocationLog::where('employee_id', $employee->id)
                ->where('datetime', $current->toDateTimeString())
                ->exists();

            if (!$exists) {
                $totalMinutesSinceStart = $current->diffInMinutes($current->copy()->startOfDay());
                $coordIndex = abs((int) floor($totalMinutesSinceStart / 20)) % 20;
                $coord = $uniqueCoords[$coordIndex];

                \App\Models\LocationLog::create([
                    'employee_id' => $employee->id,
                    'datetime' => $current->copy(),
                    'latitude' => $coord['lat'],
                    'longitude' => $coord['lng'],
                ]);
                $count++;
            }
            $current->addMinute();
        }
        
        if ($count > 0) {
            Log::info("GPS Incremental: Created {$count} points for {$employee->name}");
        }
    }

    private function getDailyUniqueCoords($employee, $date)
    {
        // Gunakan seed unik per pegawai per hari agar koordinat konsisten sepanjang hari
        mt_srand(crc32($employee->id . $date));
        
        $homeLat = (float) $employee->home_latitude;
        $homeLng = (float) $employee->home_longitude;
        $earthRadius = 6371000.0;
        
        $coords = [];
        for ($j = 0; $j < 20; $j++) {
            $isAtHome = mt_rand(1, 100) <= 85;
            if ($isAtHome) {
                $baseLat = $homeLat; $baseLng = $homeLng; $maxOffset = 45;
            } else {
                $dist = mt_rand(500, 1500); $bear = deg2rad(mt_rand(0, 359));
                $angDist = $dist / $earthRadius;
                $latRad = deg2rad($homeLat); $lngRad = deg2rad($homeLng);
                $outLatRad = asin(sin($latRad) * cos($angDist) + cos($latRad) * sin($angDist) * cos($bear));
                $outLngRad = $lngRad + atan2(sin($bear) * sin($angDist) * cos($latRad), cos($angDist) - sin($latRad) * sin($outLatRad));
                $baseLat = rad2deg($outLatRad); $baseLng = rad2deg($outLngRad); $maxOffset = 50;
            }

            $offDist = mt_rand(0, $maxOffset); $offBear = deg2rad(mt_rand(0, 359));
            $offAng = $offDist / $earthRadius;
            $bLatRad = deg2rad($baseLat); $bLngRad = deg2rad($baseLng);
            $pLatRad = asin(sin($bLatRad) * cos($offAng) + cos($bLatRad) * sin($offAng) * cos($offBear));
            $pLngRad = $bLngRad + atan2(sin($offBear) * sin($offAng) * cos($bLatRad), cos($offAng) - sin($bLatRad) * sin($pLatRad));
            $coords[] = ['lat' => rad2deg($pLatRad), 'lng' => rad2deg($pLngRad)];
        }
        
        // Reset seed agar tidak mengganggu mt_rand lain
        mt_srand();
        return $coords;
    }
}
