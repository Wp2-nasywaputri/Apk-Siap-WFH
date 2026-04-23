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
            $this->info('Weekend skip.');
            return;
        }

        // Jam kerja WFH biasanya 07:30 - 16:00
        $currentHour = $now->hour;
        if ($currentHour < 7 || $currentHour > 16) {
            $this->info('Outside working hours skip.');
            return;
        }

        $employees = Employee::where('wfh_whitelist', true)
            ->where('status', 'active')
            ->get();

        if ($employees->isEmpty()) {
            $this->info('No whitelisted employees found.');
            return;
        }

        $this->info('Generating logs for ' . $employees->count() . ' employees for hour ' . $currentHour);

        foreach ($employees as $employee) {
            $this->generateForEmployee($employee, $now);
        }

        $this->info('Done.');
    }

    private function generateForEmployee($employee, Carbon $now)
    {
        if ($employee->home_latitude === null || $employee->home_longitude === null) {
            return;
        }

        $date = $now->toDateString();
        $startOfHour = $now->copy()->startOfHour();
        // Jika jam 7, mulai dari 07:30
        if ($now->hour == 7) {
            $startOfHour = $now->copy()->hour(7)->minute(30)->second(0);
        }

        $points = 60; // 60 titik per jam (1 per menit)
        if ($now->hour == 7) $points = 30; // Hanya 30 menit jika jam 7

        $homeLat = (float) $employee->home_latitude;
        $homeLng = (float) $employee->home_longitude;
        $earthRadius = 6371000.0;

        // Buat 2-3 koordinat unik untuk jam ini saja agar terlihat menetap tapi ada sedikit pergerakan antar jam
        $uniqueForThisHour = [];
        for ($j = 0; $j < 3; $j++) {
            // 85% kemungkinan di area rumah (<50m)
            $isAtHome = mt_rand(1, 100) <= 85;
            
            if ($isAtHome) {
                $baseLat = $homeLat;
                $baseLng = $homeLng;
                $maxOffset = 45;
            } else {
                $outsideDistance = mt_rand(500, 1500);
                $outsideBearing = deg2rad(mt_rand(0, 359));
                $outsideAngDist = $outsideDistance / $earthRadius;
                $latRad = deg2rad($homeLat);
                $lngRad = deg2rad($homeLng);

                $outLatRad = asin(sin($latRad) * cos($outsideAngDist) + cos($latRad) * sin($outsideAngDist) * cos($outsideBearing));
                $outLngRad = $lngRad + atan2(sin($outsideBearing) * sin($outsideAngDist) * cos($latRad), cos($outsideAngDist) - sin($latRad) * sin($outLatRad));
                
                $baseLat = rad2deg($outLatRad);
                $baseLng = rad2deg($outLngRad);
                $maxOffset = 50;
            }

            // Jitter
            $offDist = mt_rand(0, $maxOffset);
            $offBear = deg2rad(mt_rand(0, 359));
            $offAng = $offDist / $earthRadius;
            $bLatRad = deg2rad($baseLat);
            $bLngRad = deg2rad($baseLng);

            $pLatRad = asin(sin($bLatRad) * cos($offAng) + cos($bLatRad) * sin($offAng) * cos($offBear));
            $pLngRad = $bLngRad + atan2(sin($offBear) * sin($offAng) * cos($bLatRad), cos($offAng) - sin($bLatRad) * sin($pLatRad));
            
            $uniqueForThisHour[] = ['lat' => rad2deg($pLatRad), 'lng' => rad2deg($pLngRad)];
        }

        for ($i = 0; $i < $points; $i++) {
            $ts = $startOfHour->copy()->addMinutes($i);
            
            // Cek jika sudah ada log di menit ini (hindari duplikat jika command dijalankan ulang)
            $exists = LocationLog::where('employee_id', $employee->id)
                ->where('datetime', $ts->toDateTimeString())
                ->exists();
            
            if ($exists) continue;

            // Pilih koordinat (ganti tiap 20 menit)
            $coord = $uniqueForThisHour[floor($i / 20)] ?? $uniqueForThisHour[0];

            LocationLog::create([
                'employee_id' => $employee->id,
                'datetime' => $ts,
                'latitude' => $coord['lat'],
                'longitude' => $coord['lng'],
            ]);
        }
    }
}
