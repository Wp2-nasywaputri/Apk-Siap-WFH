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

        // Jam operasional pengecekan: 07:30 - 16:30
        $currentHour = $now->hour;
        $currentMinute = $now->minute;
        
        if ($currentHour < 7 || ($currentHour == 7 && $currentMinute < 30) || $currentHour > 16) {
            // Kecuali tepat jam 16:30, kita tetap izinkan lewat untuk generate terakhir
            if (!($currentHour == 16 && $currentMinute >= 30)) {
                return;
            }
        }

        $employees = Employee::where('wfh_whitelist', true)
            ->where('status', 'active')
            ->get();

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

        // JIKA BELUM ABSEN MASUK -> SKIP (tunggu pegawai absen asli dulu)
        if (!$attendance || !$attendance->check_in) {
            return;
        }

        // JIKA SUDAH ABSEN PULANG -> SKIP (kecuali sudah jam 16:30 untuk penutupan)
        if ($attendance->check_out && !($now->hour == 16 && $now->minute >= 30)) {
            return;
        }

        // Tentukan batas waktu generate untuk jam ini
        $startOfHour = $now->copy()->startOfHour();
        // Jika ini jam absen masuknya, mulai dari menit absen masuk
        if ($attendance->check_in->isSameHour($now)) {
            $startOfHour = $attendance->check_in->copy();
        }

        $endOfHour = $now->copy()->endOfHour();
        // Jika sudah jam 16:00 ke atas, batasi sampai jam 16:00 (akhir jam kerja)
        if ($now->hour >= 16) {
            $endOfHour = $now->copy()->hour(16)->minute(0)->second(0);
        }

        // Khusus jam 16:30: pastikan semua titik dari check_in s/d 16:00 sudah terisi
        if ($now->hour == 16 && $now->minute >= 30) {
            $this->generateFinalSweep($employee, $attendance->check_in);
            return;
        }

        $this->generatePoints($employee, $startOfHour, $endOfHour);
    }

    private function generateFinalSweep($employee, $checkIn)
    {
        $start = $checkIn->copy();
        $end = $checkIn->copy()->hour(16)->minute(0)->second(0);
        $this->generatePoints($employee, $start, $end);
    }

    private function generatePoints($employee, $start, $end)
    {
        if ($start->gt($end)) return;

        $homeLat = (float) $employee->home_latitude;
        $homeLng = (float) $employee->home_longitude;
        $earthRadius = 6371000.0;

        // Siapkan 20 koordinat unik harian (seeding berdasarkan tanggal agar konsisten seharian)
        $uniqueCoords = $this->getDailyUniqueCoords($employee, $start->toDateString());

        $current = $start->copy()->second(0);
        while ($current->lte($end)) {
            // Cek duplikat
            $exists = \App\Models\LocationLog::where('employee_id', $employee->id)
                ->where('datetime', $current->toDateTimeString())
                ->exists();

            if (!$exists) {
                // Pilih salah satu dari 20 koordinat unik secara bergantian (setiap 20 menit)
                // Gunakan jam & menit untuk menentukan index agar konsisten jika di-run ulang
                $totalMinutesSinceStart = $current->diffInMinutes($current->copy()->startOfDay());
                $coordIndex = (int) floor($totalMinutesSinceStart / 20) % 20;
                $coord = $uniqueCoords[$coordIndex];

                \App\Models\LocationLog::create([
                    'employee_id' => $employee->id,
                    'datetime' => $current->copy(),
                    'latitude' => $coord['lat'],
                    'longitude' => $coord['lng'],
                ]);
            }
            $current->addMinute();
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
