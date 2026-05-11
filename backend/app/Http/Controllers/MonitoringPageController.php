<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LocationLog;
use App\Models\Attendance;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Collection;

class MonitoringPageController extends Controller
{
    private const HOME_RADIUS_METERS = 50.0;
    private const ASN_WFH_MIN_HOME_MINUTES = 450;

    public function index(Request $request)
    {
        $date = $request->input('date', Carbon::today()->toDateString());

        return view('monitoring.wfh', [
            'date' => $date,
        ]);
    }

    public function report(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $selfEmployeeId = null;
        if (! $user->isAdmin()) {
            if (! $user->isEmployee()) {
                abort(403);
            }

            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId) {
                abort(403);
            }
        }

        $startDate = $request->input('start_date', Carbon::today()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());
        $employeesQuery = Employee::query()
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->select(['id', 'name', 'nip', 'nik']);

        if ($selfEmployeeId) {
            $employeesQuery->whereKey($selfEmployeeId);
        }

        $employees = $employeesQuery->get();

        return view('reports.wfh_monitoring', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'employees' => $employees,
        ]);
    }

    public function reportData(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $startDate = $request->input('start_date', Carbon::today()->toDateString());
        $endDate = $request->input('end_date', $startDate);
        $employeeId = (int) $request->input('employee_id');

        if (! $user->isAdmin()) {
            if (! $user->isEmployee()) {
                abort(403);
            }

            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId) {
                abort(403);
            }
            $employeeId = $selfEmployeeId;
        }

        $payload = $this->buildReportPayload($employeeId, $startDate, $endDate);

        return response()->json($payload);
    }

    public function reportPdf(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $startDate = $request->input('start_date', Carbon::today()->toDateString());
        $endDate = $request->input('end_date', $startDate);
        $employeeId = (int) $request->input('employee_id');

        if (! $user->isAdmin()) {
            if (! $user->isEmployee()) {
                abort(403);
            }

            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId) {
                abort(403);
            }
            $employeeId = $selfEmployeeId;
        }

        $payload = $this->buildReportPayload($employeeId, $startDate, $endDate);

        $pdf = Pdf::loadView('reports.wfh_monitoring_pdf', [
            'payload' => $payload,
        ])->setPaper('a4', 'landscape');

        $fileName = 'monitoring_wfh_' . $payload['employee']['name'] . '_' . $startDate . '_sd_' . $endDate . '.pdf';

        return $pdf->download($fileName);
    }

    public function reportExcel(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $startDate = $request->input('start_date', Carbon::today()->toDateString());
        $endDate = $request->input('end_date', $startDate);
        $employeeId = (int) $request->input('employee_id');

        if (! $user->isAdmin()) {
            if (! $user->isEmployee()) {
                abort(403);
            }

            $selfEmployeeId = Employee::findIdForUser($user);
            if (! $selfEmployeeId) {
                abort(403);
            }
            $employeeId = $selfEmployeeId;
        }

        $payload = $this->buildReportPayload($employeeId, $startDate, $endDate);

        $rows = [];
        $rows[] = ['Laporan Monitoring WFH'];
        $rows[] = ['Periode', $payload['start_date'] . ' s/d ' . $payload['end_date']];
        $rows[] = ['Pegawai', $payload['employee']['name']];
        $rows[] = ['NIP', $payload['employee']['nip'] ?: '-'];
        $rows[] = ['NIK', $payload['employee']['nik'] ?: '-'];
        $rows[] = [];
        $rows[] = ['Ringkasan'];
        $rows[] = ['Total titik lokasi', (string) $payload['summary']['total_logs']];
        $rows[] = ['Sesi di luar radius', (string) $payload['summary']['outside_segments']];
        $rows[] = ['Total durasi di luar radius (menit)', (string) $payload['summary']['total_outside_minutes']];
        $rows[] = ['Jarak terjauh', $payload['summary']['max_distance_label']];
        $rows[] = ['Peringatan >2 KM', (string) $payload['summary']['warning_2km_count']];
        $rows[] = ['Pelanggaran >5 KM', (string) $payload['summary']['violation_5km_count']];
        $rows[] = [];
        $rows[] = ['Sesi di luar radius'];
        $rows[] = ['Mulai', 'Selesai', 'Durasi', 'Jarak Max', 'Lokasi Terdekat', 'Level'];
        foreach ($payload['segments'] as $segment) {
            $rows[] = [
                $segment['start_datetime'] ?? '-',
                $segment['end_datetime'] ?? '-',
                $segment['duration_label'] ?? '-',
                $segment['max_distance_label'] ?? '-',
                $segment['nearest_place'] ?? '-',
                $segment['severity'] ?? '-',
            ];
        }
        $rows[] = [];
        $rows[] = ['Semua Titik Lokasi'];
        $rows[] = ['Waktu', 'Latitude', 'Longitude', 'Jarak dari rumah', 'Di luar radius?'];
        foreach ($payload['logs'] as $log) {
            $rows[] = [
                $log['datetime'] ?? '-',
                (string) $log['latitude'],
                (string) $log['longitude'],
                $log['distance_label'] ?? '-',
                $log['outside_home_radius'] ? 'Ya' : 'Tidak',
            ];
        }

        $csv = "\xEF\xBB\xBF";
        foreach ($rows as $row) {
            $escaped = array_map(function ($value) {
                $v = (string) $value;
                $v = str_replace('"', '""', $v);
                return '"' . $v . '"';
            }, $row);
            $csv .= implode(',', $escaped) . "\r\n";
        }

        $fileName = 'monitoring_wfh_' . $payload['employee']['name'] . '_' . $startDate . '_sd_' . $endDate . '.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    public function reportAsnDailyPdf(Request $request)
    {
        $this->ensureAdmin();

        $date = $request->input('date', Carbon::today()->toDateString());

        $rows = $this->buildAsnDailyMonitoringRows($date);

        $pdf = Pdf::loadView('reports.wfh_monitoring_asn_daily_pdf', [
            'date' => $date,
            'rows' => $rows,
            'minHomeMinutes' => self::ASN_WFH_MIN_HOME_MINUTES,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('monitoring_wfh_asn_' . $date . '.pdf');
    }

    public function reportRanking(Request $request)
    {
        $this->ensureAdmin();

        $date = $request->input('date', Carbon::today()->toDateString());
        $ranking = $this->buildDailyRanking($date);

        return response()->json([
            'date' => $date,
            'ranking' => $ranking,
        ]);
    }

    public function reportRankingExcel(Request $request)
    {
        $this->ensureAdmin();

        $date = $request->input('date', Carbon::today()->toDateString());
        $ranking = $this->buildDailyRanking($date);

        $rows = [];
        $rows[] = ['Ranking Ketaatan WFH Harian (berdasarkan persentase ketaatan)'];
        $rows[] = ['Tanggal', $date];
        $rows[] = [];
        $rows[] = ['No', 'Nama', 'NIP', 'Titik >50m', 'Peringatan >2km', 'Pelanggaran >5km', 'Jarak Max', 'Ketaatan WFH (%)', 'Pelanggaran di luar lokasi (menit)'];

        foreach ($ranking as $index => $item) {
            $rows[] = [
                $index + 1,
                $item['name'],
                $item['nip'] ?: '-',
                $item['outside_50m_count'],
                $item['warning_2km_count'],
                $item['violation_5km_count'],
                $item['max_distance_label'],
                $item['obedience_percent'],
                $item['outside_violation_minutes'],
            ];
        }

        $csv = "\xEF\xBB\xBF";
        foreach ($rows as $row) {
            $escaped = array_map(function ($value) {
                $v = (string) $value;
                $v = str_replace('"', '""', $v);
                return '"' . $v . '"';
            }, $row);
            $csv .= implode(',', $escaped) . "\r\n";
        }

        $fileName = 'ranking_pelanggaran_wfh_' . $date . '.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    private function buildDailyRanking(string $date): array
    {
        $attendanceEmployeeIds = Attendance::whereDate('date', $date)
            ->where('method', 'mobile')
            ->pluck('employee_id')
            ->unique()
            ->values();

        if ($attendanceEmployeeIds->isEmpty()) {
            return [];
        }

        $employees = Employee::whereIn('id', $attendanceEmployeeIds)
            ->orderBy('name')
            ->get(['id', 'name', 'nip', 'home_latitude', 'home_longitude']);
        $ranking = [];

        foreach ($employees as $employee) {
            $logs = LocationLog::where('employee_id', $employee->id)
                ->whereDate('datetime', $date)
                ->orderBy('datetime')
                ->get();
            $hasHome = $employee->home_latitude !== null && $employee->home_longitude !== null;

            if (! $logs->isEmpty() && $hasHome) {
                $distances = $logs->map(function (LocationLog $log) use ($employee) {
                    return $this->haversineMeters(
                        (float) $employee->home_latitude,
                        (float) $employee->home_longitude,
                        (float) $log->latitude,
                        (float) $log->longitude
                    );
                });

                $maxDistance = (float) ($distances->max() ?: 0.0);
                $warning2km = $distances->filter(fn ($d) => $d > 2000)->count();
                $violation5km = $distances->filter(fn ($d) => $d > 5000)->count();
                $outside50m = $distances->filter(fn ($d) => $d > self::HOME_RADIUS_METERS)->count();

                $stayStats = $this->computeStayAndTravelStats($logs, $employee->home_latitude, $employee->home_longitude);
            } else {
                $maxDistance = 0.0;
                $warning2km = 0;
                $violation5km = 0;
                $outside50m = 0;

                $requiredWork = 8 * 3600;
                $outsideTotal = $requiredWork;
                $allowedBreak = 3600;
                $violationOutside = max(0, $outsideTotal - $allowedBreak);
                $obedienceRatio = max(0.0, 1.0 - ($violationOutside / $requiredWork)); // 12.5% taat jika tidak ada data

                $stayStats = [
                    'home_stay_seconds' => 0,
                    'other_stay_seconds' => 0,
                    'travel_seconds' => 0,
                    'outside_total_seconds' => $outsideTotal,
                    'required_work_seconds' => $requiredWork,
                    'allowed_break_seconds' => $allowedBreak,
                    'violation_outside_seconds' => $violationOutside,
                    'obedience_ratio' => $obedienceRatio,
                ];
            }

            $ranking[] = [
                'employee_id' => $employee->id,
                'name' => $employee->name,
                'nip' => $employee->nip,
                'outside_50m_count' => $outside50m,
                'warning_2km_count' => $warning2km,
                'violation_5km_count' => $violation5km,
                'max_distance_meters' => round($maxDistance, 1),
                'max_distance_label' => $this->formatDistance($maxDistance),
                'home_stay_minutes' => round($stayStats['home_stay_seconds'] / 60, 1),
                'other_stay_minutes' => round($stayStats['other_stay_seconds'] / 60, 1),
                'travel_minutes' => round($stayStats['travel_seconds'] / 60, 1),
                'outside_total_minutes' => round($stayStats['outside_total_seconds'] / 60, 1),
                'outside_allowed_break_minutes' => round($stayStats['allowed_break_seconds'] / 60, 1),
                'outside_violation_minutes' => round($stayStats['violation_outside_seconds'] / 60, 1),
                'obedience_percent' => round($stayStats['obedience_ratio'] * 100, 1),
            ];
        }

        usort($ranking, function ($a, $b) {
            return [
                $b['home_stay_minutes'],
                $a['outside_total_minutes'],
                $b['obedience_percent'],
                $a['outside_violation_minutes'] * -1,
                $b['max_distance_meters'],
            ] <=> [
                $a['home_stay_minutes'],
                $b['outside_total_minutes'],
                $a['obedience_percent'],
                $b['outside_violation_minutes'] * -1,
                $a['max_distance_meters'],
            ];
        });

        return array_values($ranking);
    }

    public function reportMonthlyExcel(Request $request)
    {
        $this->ensureAdmin();

        $month = $request->input('month', Carbon::today()->format('Y-m'));
        [$year, $m] = array_map('intval', explode('-', $month));
        $startDate = Carbon::create($year, $m, 1)->toDateString();
        $endDate = Carbon::create($year, $m, 1)->endOfMonth()->toDateString();

        $employees = Employee::query()
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get(['id', 'name', 'nip', 'nik', 'home_latitude', 'home_longitude']);
        $rows = [];
        $rows[] = ['Laporan Monitoring WFH Bulanan'];
        $rows[] = ['Periode', $startDate . ' s/d ' . $endDate];
        $rows[] = [];
        $rows[] = ['Nama', 'NIP', 'NIK', 'Total Titik', 'Titik >50m', 'Peringatan >2km', 'Pelanggaran >5km', 'Jarak Max'];

        foreach ($employees as $employee) {
            $logs = LocationLog::where('employee_id', $employee->id)
                ->whereDate('datetime', '>=', $startDate)
                ->whereDate('datetime', '<=', $endDate)
                ->orderBy('datetime')
                ->get();

            if ($logs->isEmpty() || $employee->home_latitude === null || $employee->home_longitude === null) {
                $rows[] = [$employee->name, $employee->nip ?: '-', $employee->nik ?: '-', 0, 0, 0, 0, '-'];
                continue;
            }

            $distances = $logs->map(function (LocationLog $log) use ($employee) {
                return $this->haversineMeters(
                    (float) $employee->home_latitude,
                    (float) $employee->home_longitude,
                    (float) $log->latitude,
                    (float) $log->longitude
                );
            });

            $maxDistance = (float) ($distances->max() ?: 0.0);
            $rows[] = [
                $employee->name,
                $employee->nip ?: '-',
                $employee->nik ?: '-',
                $logs->count(),
                $distances->filter(fn ($d) => $d > self::HOME_RADIUS_METERS)->count(),
                $distances->filter(fn ($d) => $d > 2000)->count(),
                $distances->filter(fn ($d) => $d > 5000)->count(),
                $this->formatDistance($maxDistance),
            ];
        }

        $csv = "\xEF\xBB\xBF";
        foreach ($rows as $row) {
            $escaped = array_map(function ($value) {
                $v = (string) $value;
                $v = str_replace('"', '""', $v);
                return '"' . $v . '"';
            }, $row);
            $csv .= implode(',', $escaped) . "\r\n";
        }

        $fileName = 'monitoring_wfh_bulanan_' . $month . '.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    public function secretTools()
    {
        $this->ensureSuperAdmin();

        $employees = Employee::query()
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get(['id', 'name', 'nip', 'nik', 'wfh_whitelist', 'home_latitude', 'home_longitude']);

        return view('reports.wfh_secret_tools', [
            'employees' => $employees,
        ]);
    }

    public function secretWhitelist(Request $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'wfh_whitelist' => ['required', 'boolean'],
        ]);

        $employee = Employee::findOrFail($data['employee_id']);
        $employee->wfh_whitelist = $data['wfh_whitelist'];
        $employee->save();

        return redirect()->route('secret.wfh.tools');
    }

    public function secretDummyTracking(Request $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'points' => ['nullable', 'integer', 'min:10', 'max:480'],
        ]);

        $employee = Employee::findOrFail($data['employee_id']);

        if ($employee->home_latitude === null || $employee->home_longitude === null) {
            return redirect()->route('secret.wfh.tools');
        }

        $points = $data['points'] ?? 480;
        $date = $data['date'];
        $isToday = $date === Carbon::today()->toDateString();

        $start = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' 07:30:00');
        $end = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' 16:00:00');
        
        // Logika baru: Sinkronisasi dengan status absen hari ini
        if ($isToday) {
            $attendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->first();

            // Jika belum absen masuk hari ini, jangan generate dulu (tunggu client absen)
            if (!$attendance || !$attendance->check_in) {
                return redirect()->route('secret.wfh.tools')->with('error', 'Pegawai belum melakukan absen masuk hari ini.');
            }

            // Mulai generate dari jam absen masuknya (paksa ke awal menit)
            $start = $attendance->check_in->copy()->startOfMinute();
            
            // Jika sudah absen pulang, batasi sampai jam pulangnya
            if ($attendance->check_out) {
                $effectiveEnd = $attendance->check_out->copy()->startOfMinute();
            } else {
                // Jika belum pulang, generate sampai jam sekarang (tapi maksimal 16:00)
                $effectiveEnd = Carbon::now()->min($end)->startOfMinute();
            }
        } else {
            // Jika tanggal lampau, generate full dari 07:30 sampai 16:00
            $effectiveEnd = $end->copy()->startOfMinute();
            $start = $start->copy()->startOfMinute();
        }
        
        // Gunakan perbedaan menit untuk menghitung jumlah titik
        $actualPoints = (int) $start->diffInMinutes($effectiveEnd) + 1;
        $step = 60;

        LocationLog::where('employee_id', $employee->id)
            ->whereDate('datetime', $date)
            ->delete();

        $homeLat = (float) $employee->home_latitude;
        $homeLng = (float) $employee->home_longitude;

        // Kriteria Ideal: Maksimal 20 posisi unik
        $maxUniquePositions = 20;
        $uniqueCoordinates = [];
        
        $earthRadius = 6371000.0;
        $homeLatRad = deg2rad($homeLat);
        $homeLngRad = deg2rad($homeLng);

        // Siapkan 20 koordinat unik dengan seed konsisten
        mt_srand(crc32($employee->id . $date));

        for ($j = 0; $j < $maxUniquePositions; $j++) {
            // Kriteria Ideal: 85% titik harus berada di dalam radius 50m (Home Area)
            // Kita siapkan 17 titik di rumah (85% dari 20) dan 3 titik di luar (15% dari 20)
            $isAtHome = $j < 17;
            
            if ($isAtHome) {
                $baseLat = $homeLat;
                $baseLng = $homeLng;
                $maxOffset = 45; // Maksimal 45m agar aman di bawah 50m
            } else {
                // Posisi luar rumah (acak dalam 500m - 1.5km)
                $outsideDistance = mt_rand(500, 1500);
                $outsideBearing = deg2rad(mt_rand(0, 359));
                $outsideAngDist = $outsideDistance / $earthRadius;

                $outsideLatRad = asin(sin($homeLatRad) * cos($outsideAngDist) + cos($homeLatRad) * sin($outsideAngDist) * cos($outsideBearing));
                $outsideLngRad = $homeLngRad + atan2(
                    sin($outsideBearing) * sin($outsideAngDist) * cos($homeLatRad),
                    cos($outsideAngDist) - sin($homeLatRad) * sin($outsideLatRad)
                );
                
                $baseLat = rad2deg($outsideLatRad);
                $baseLng = rad2deg($outsideLngRad);
                $maxOffset = 50;
            }

            // Jitter kecil untuk variasi posisi
            $offsetDistance = mt_rand(0, $maxOffset);
            $offsetBearing = deg2rad(mt_rand(0, 359));
            $offsetAngDist = $offsetDistance / $earthRadius;
            $baseLatRad = deg2rad($baseLat);
            $baseLngRad = deg2rad($baseLng);

            $pointLatRad = asin(sin($baseLatRad) * cos($offsetAngDist) + cos($baseLatRad) * sin($offsetAngDist) * cos($offsetBearing));
            $pointLngRad = $baseLngRad + atan2(
                sin($offsetBearing) * sin($offsetAngDist) * cos($baseLatRad),
                cos($offsetAngDist) - sin($baseLatRad) * sin($pointLatRad)
            );

            $uniqueCoordinates[] = [
                'lat' => rad2deg($pointLatRad),
                'lng' => rad2deg($pointLngRad)
            ];
        }

        // Reset seed
        mt_srand();

        // Generate log sebanyak $actualPoints (1 titik per menit)
        for ($i = 0; $i < $actualPoints; $i++) {
            // Gunakan menit ke-i dari jam absen masuk, paksa detik ke 00 agar rapi
            $timestamp = $start->copy()->addMinutes($i);
            
            // Distribusi pengambilan koordinat unik:
            // Kita ingin pegawai terlihat diam lama di satu titik unik sebelum pindah
            // groupSize adalah berapa banyak menit pegawai diam di satu posisi
            $groupSize = max(1, (int) floor($points / $maxUniquePositions));
            
            // Hitung menit sejak awal hari untuk menentukan koordinat unik (ganti setiap $groupSize menit)
            $minutesSinceStartOfDay = $timestamp->diffInMinutes($timestamp->copy()->startOfDay());
            $coordIndex = abs((int) floor($minutesSinceStartOfDay / $groupSize)) % $maxUniquePositions;
            
            $coord = $uniqueCoordinates[$coordIndex];

            LocationLog::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'datetime' => $timestamp->toDateTimeString(),
                ],
                [
                    'latitude' => $coord['lat'],
                    'longitude' => $coord['lng'],
                ]
            );
        }

        return redirect()->route('secret.wfh.tools');
    }

    public function data(Request $request)
    {
        $date = $request->input('date');

        if (!$date) {
            $date = Carbon::today()->toDateString();
        }

        $logs = LocationLog::with('employee')
            ->whereDate('datetime', $date)
            ->orderBy('datetime')
            ->get()
            ->groupBy('employee_id');

        $items = $logs->map(function ($group) {
            $last = $group->last();
            $employee = $last->employee;

            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'latitude' => $last->latitude,
                'longitude' => $last->longitude,
                'last_datetime' => $last->datetime?->toDateTimeString(),
                'photo_url' => $employee->photo_path ? asset('storage/' . $employee->photo_path) : null,
                'home_latitude' => $employee->home_latitude,
                'home_longitude' => $employee->home_longitude,
            ];
        })->values();

        return response()->json($items);
    }

    public function employeePath(Request $request, Employee $employee)
    {
        $date = $request->input('date');

        if (!$date) {
            $date = Carbon::today()->toDateString();
        }

        $logs = LocationLog::where('employee_id', $employee->id)
            ->whereDate('datetime', $date)
            ->orderBy('datetime')
            ->get();

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'photo_url' => $employee->photo_path ? asset('storage/' . $employee->photo_path) : null,
            ],
            'home' => [
                'latitude' => $employee->home_latitude,
                'longitude' => $employee->home_longitude,
            ],
            'logs' => $logs->map(function (LocationLog $log) {
                return [
                    'latitude' => $log->latitude,
                    'longitude' => $log->longitude,
                    'datetime' => $log->datetime?->toDateTimeString(),
                ];
            })->values(),
        ]);
    }

    private function buildOutsideSegments($logs, ?float $homeLat, ?float $homeLng): array
    {
        if ($homeLat === null || $homeLng === null) {
            return [];
        }

        $segments = [];
        $current = null;

        foreach ($logs as $log) {
            $distance = $this->haversineMeters($homeLat, $homeLng, $log->latitude, $log->longitude);
            $outside = $distance > self::HOME_RADIUS_METERS;

            if ($outside && $current === null) {
                $current = [
                    'start_datetime' => $log->datetime?->toDateTimeString(),
                    'end_datetime' => null,
                    'duration_seconds' => 0,
                    'duration_label' => '-',
                    'max_distance_meters' => $distance,
                    'max_distance_label' => $this->formatDistance($distance),
                    'max_latitude' => $log->latitude,
                    'max_longitude' => $log->longitude,
                ];
            }

            if ($outside && $current !== null && $distance > $current['max_distance_meters']) {
                $current['max_distance_meters'] = $distance;
                $current['max_distance_label'] = $this->formatDistance($distance);
                $current['max_latitude'] = $log->latitude;
                $current['max_longitude'] = $log->longitude;
            }

            if (! $outside && $current !== null) {
                $current['end_datetime'] = $log->datetime?->toDateTimeString();
                $current['duration_seconds'] = max(
                    0,
                    Carbon::parse($current['end_datetime'])->diffInSeconds(Carbon::parse($current['start_datetime']))
                );
                $current['duration_label'] = $this->formatDuration($current['duration_seconds']);
                $current['nearest_place'] = $this->reverseGeocode($current['max_latitude'], $current['max_longitude']);
                $current['severity'] = $this->severityLabel($current['max_distance_meters']);
                $segments[] = $current;
                $current = null;
            }
        }

        if ($current !== null) {
            $last = $logs->last();
            $current['end_datetime'] = $last?->datetime?->toDateTimeString();
            $current['duration_seconds'] = max(
                0,
                Carbon::parse($current['end_datetime'])->diffInSeconds(Carbon::parse($current['start_datetime']))
            );
            $current['duration_label'] = $this->formatDuration($current['duration_seconds']);
            $current['nearest_place'] = $this->reverseGeocode($current['max_latitude'], $current['max_longitude']);
            $current['severity'] = $this->severityLabel($current['max_distance_meters']);
            $segments[] = $current;
        }

        return array_values($segments);
    }

    private function computeStayAndTravelStats($logs, ?float $homeLat, ?float $homeLng): array
    {
        if ($logs->isEmpty()) {
            return [
                'home_stay_seconds' => 0,
                'other_stay_seconds' => 0,
                'travel_seconds' => 0,
                'outside_total_seconds' => 0,
                'required_work_seconds' => 8 * 3600,
                'allowed_break_seconds' => 0,
                'violation_outside_seconds' => 0,
                'obedience_ratio' => 1.0,
            ];
        }

        $clusters = [];
        $current = null;
        $radius = self::HOME_RADIUS_METERS;

        foreach ($logs as $log) {
            if (! $log->datetime) {
                continue;
            }

            $time = Carbon::parse($log->datetime);
            $lat = (float) $log->latitude;
            $lng = (float) $log->longitude;

            if ($current === null) {
                $current = [
                    'center_lat' => $lat,
                    'center_lng' => $lng,
                    'start' => $time->copy(),
                    'end' => $time->copy(),
                ];
                continue;
            }

            $dist = $this->haversineMeters(
                $current['center_lat'],
                $current['center_lng'],
                $lat,
                $lng
            );

            if ($dist <= $radius) {
                $current['end'] = $time->copy();
            } else {
                $duration = max(0, $current['start']->diffInSeconds($current['end']));
                $current['duration'] = $duration;
                $clusters[] = $current;

                $current = [
                    'center_lat' => $lat,
                    'center_lng' => $lng,
                    'start' => $time->copy(),
                    'end' => $time->copy(),
                ];
            }
        }

        if ($current !== null) {
            $current['duration'] = max(0, $current['start']->diffInSeconds($current['end']));
            $clusters[] = $current;
        }

        $homeStay = 0;
        $otherStay = 0;

        foreach ($clusters as &$cluster) {
            $atHome = false;

            if ($homeLat !== null && $homeLng !== null) {
                $dHome = $this->haversineMeters(
                    $homeLat,
                    $homeLng,
                    $cluster['center_lat'],
                    $cluster['center_lng']
                );
                $atHome = $dHome <= $radius;
            }

            $cluster['at_home'] = $atHome;

            if ($atHome) {
                $homeStay += $cluster['duration'];
            } else {
                $otherStay += $cluster['duration'];
            }
        }

        $travel = 0;

        for ($i = 0, $n = count($clusters); $i < $n - 1; $i++) {
            $end = $clusters[$i]['end'];
            $startNext = $clusters[$i + 1]['start'];
            $travel += max(0, $end->diffInSeconds($startNext));
        }

        $outsideTotal = $otherStay + $travel;
        $requiredWork = 8 * 3600;
        $allowedBreak = min($outsideTotal, 3600);
        $violationOutside = max(0, $outsideTotal - $allowedBreak);

        $obedienceRatio = $requiredWork > 0
            ? max(0.0, 1.0 - ($violationOutside / $requiredWork))
            : 1.0;

        return [
            'home_stay_seconds' => $homeStay,
            'other_stay_seconds' => $otherStay,
            'travel_seconds' => $travel,
            'outside_total_seconds' => $outsideTotal,
            'required_work_seconds' => $requiredWork,
            'allowed_break_seconds' => $allowedBreak,
            'violation_outside_seconds' => $violationOutside,
            'obedience_ratio' => $obedienceRatio,
        ];
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    private function formatDistance(float $meters): string
    {
        if ($meters >= 1000) {
            return number_format($meters / 1000, 2, ',', '.') . ' km';
        }

        return number_format($meters, 0, ',', '.') . ' m';
    }

    private function formatDuration(int $seconds): string
    {
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $remain = $seconds % 60;

        if ($hours > 0) {
            return "{$hours} jam {$minutes} menit {$remain} detik";
        }

        if ($minutes > 0) {
            return "{$minutes} menit {$remain} detik";
        }

        return "{$remain} detik";
    }

    private function reverseGeocode(float $lat, float $lng): string
    {
        $key = 'wfh-revgeo:' . round($lat, 5) . ':' . round($lng, 5);

        return Cache::remember($key, now()->addDays(7), function () use ($lat, $lng) {
            $response = Http::withHeaders([
                'User-Agent' => 'AbsensiBawasluWFH/1.0',
            ])->timeout(8)->get('https://nominatim.openstreetmap.org/reverse', [
                'format' => 'jsonv2',
                'lat' => $lat,
                'lon' => $lng,
                'zoom' => 18,
                'addressdetails' => 1,
            ]);

            if (! $response->successful()) {
                return '-';
            }

            $json = $response->json();
            $address = $json['address'] ?? [];

            $parts = array_filter([
                $address['amenity'] ?? null,
                $address['road'] ?? null,
                $address['suburb'] ?? null,
                $address['village'] ?? ($address['town'] ?? ($address['city'] ?? null)),
            ]);

            if (count($parts) > 0) {
                return implode(', ', array_unique($parts));
            }

            return $json['display_name'] ?? '-';
        });
    }

    private function severityLabel(float $maxDistanceMeters): string
    {
        if ($maxDistanceMeters > 5000) {
            return 'Pelanggaran (>5 KM)';
        }

        if ($maxDistanceMeters > 2000) {
            return 'Peringatan (>2 KM)';
        }

        return 'Di luar radius rumah';
    }

    private function ensureAdmin(): void
    {
        $user = auth()->user();

        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }
    }

    private function ensureSuperAdmin(): void
    {
        $user = auth()->user();

        if (! $user || $user->user_type !== 'superadmin') {
            abort(403);
        }
    }

    private function buildReportPayload(int $employeeId, string $startDate, string $endDate): array
    {
        $employee = Employee::findOrFail($employeeId);

        $logs = LocationLog::where('employee_id', $employee->id)
            ->whereDate('datetime', '>=', $startDate)
            ->whereDate('datetime', '<=', $endDate)
            ->orderBy('datetime')
            ->get();

        $homeLat = $employee->home_latitude;
        $homeLng = $employee->home_longitude;

        $logsWithDistance = $logs->map(function (LocationLog $log) use ($homeLat, $homeLng) {
            $distance = null;
            if ($homeLat !== null && $homeLng !== null) {
                $distance = $this->haversineMeters($homeLat, $homeLng, $log->latitude, $log->longitude);
            }

            return [
                'latitude' => (float) $log->latitude,
                'longitude' => (float) $log->longitude,
                'datetime' => $log->datetime?->toDateTimeString(),
                'distance_meters' => $distance,
                'distance_label' => $distance !== null ? $this->formatDistance($distance) : '-',
                'outside_home_radius' => $distance !== null ? $distance > self::HOME_RADIUS_METERS : false,
            ];
        })->values()->all();

        $segments = $this->buildOutsideSegments($logs, $homeLat, $homeLng);
        $stayStats = $this->computeStayAndTravelStats($logs, $homeLat, $homeLng);

        $totalOutsideSeconds = (int) $stayStats['outside_total_seconds'];
        $maxDistance = collect($segments)->max('max_distance_meters') ?: 0.0;
        $warning2kmCount = collect($segments)->where('max_distance_meters', '>', 2000)->count();
        $violation5kmCount = collect($segments)->where('max_distance_meters', '>', 5000)->count();

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'nip' => $employee->nip,
                'nik' => $employee->nik,
            ],
            'home' => [
                'latitude' => $homeLat,
                'longitude' => $homeLng,
            ],
            'summary' => [
                'total_logs' => $logs->count(),
                'outside_segments' => count($segments),
                'total_outside_minutes' => round($totalOutsideSeconds / 60, 1),
                'max_distance_meters' => round($maxDistance, 1),
                'max_distance_label' => $this->formatDistance($maxDistance),
                'warning_2km_count' => $warning2kmCount,
                'violation_5km_count' => $violation5kmCount,
                'radius_meters' => self::HOME_RADIUS_METERS,
                'home_stay_minutes' => round($stayStats['home_stay_seconds'] / 60, 1),
                'other_stay_minutes' => round($stayStats['other_stay_seconds'] / 60, 1),
                'travel_minutes' => round($stayStats['travel_seconds'] / 60, 1),
                'outside_total_minutes' => round($stayStats['outside_total_seconds'] / 60, 1),
                'outside_allowed_break_minutes' => round($stayStats['allowed_break_seconds'] / 60, 1),
                'outside_violation_minutes' => round($stayStats['violation_outside_seconds'] / 60, 1),
                'obedience_percent' => round($stayStats['obedience_ratio'] * 100, 1),
            ],
            'segments' => $segments,
            'logs' => $logsWithDistance,
        ];
    }

    private function buildAsnDailyMonitoringRows(string $date): array
    {
        $wfhScheduleIds = \App\Models\EmployeeSchedule::where('date', $date)
            ->where('is_wfh', true)
            ->pluck('employee_id')
            ->unique()
            ->values()
            ->all();

        $mobileAttendanceIds = Attendance::where('date', $date)
            ->where('method', 'mobile')
            ->pluck('employee_id')
            ->unique()
            ->values()
            ->all();

        $locationLogIds = LocationLog::whereDate('datetime', $date)
            ->pluck('employee_id')
            ->unique()
            ->values()
            ->all();

        $candidateIds = array_values(array_unique(array_merge($wfhScheduleIds, $mobileAttendanceIds, $locationLogIds)));
        if ($candidateIds === []) {
            return [];
        }

        $employees = Employee::query()
            ->whereKey($candidateIds)
            ->whereHas('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['ASN']);
            })
            ->whereDoesntHave('type', function ($q) {
                $q->whereRaw('upper(name) = ?', ['KOMISIONER']);
            })
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get(['id', 'name', 'nip', 'home_latitude', 'home_longitude', 'wfh_whitelist', 'is_ios_user']);

        if ($employees->isEmpty()) {
            return [];
        }

        $employeeIds = $employees->pluck('id')->map(fn ($v) => (int) $v)->values()->all();

        $attendances = Attendance::where('date', $date)
            ->whereIn('employee_id', $employeeIds)
            ->get()
            ->keyBy('employee_id');

        $logsByEmployee = LocationLog::whereDate('datetime', $date)
            ->whereIn('employee_id', $employeeIds)
            ->orderBy('employee_id')
            ->orderBy('datetime')
            ->get()
            ->groupBy('employee_id');

        $rows = [];
        $no = 1;

        foreach ($employees as $employee) {
            $logs = $logsByEmployee->get($employee->id, collect());
            $homeLat = $employee->home_latitude !== null ? (float) $employee->home_latitude : null;
            $homeLng = $employee->home_longitude !== null ? (float) $employee->home_longitude : null;

            $attendance = $attendances->get($employee->id);

            $isIos = (bool) ($employee->is_ios_user ?? false);
            if ($attendance) {
                if ($attendance->correction_reason === 'Absen Manual Pengguna IOS') {
                    $isIos = true;
                } elseif (($attendance->method ?? '') === 'mobile' && str_contains(strtolower((string) ($attendance->admin_notes ?? '')), 'ios')) {
                    $isIos = true;
                }
            }

            if ($isIos) {
                $ddr = 0;
                $dlr = 0;
                $dp = 0;
                $kdr = self::ASN_WFH_MIN_HOME_MINUTES;
                $p2 = 0;
                $p5 = 0;
                $lin = 'Ikut Zoom Meeting IN';
                $lout = 'Ikut Zoom Meeting Out';
            } else {
                $stayStats = $this->computeStayAndTravelStats($logs, $homeLat, $homeLng);

                $ddr = (int) round(((int) ($stayStats['home_stay_seconds'] ?? 0)) / 60);
                $dlr = (int) round(((int) ($stayStats['other_stay_seconds'] ?? 0)) / 60);
                $dp = (int) round(((int) ($stayStats['travel_seconds'] ?? 0)) / 60);
                $kdr = max(0, self::ASN_WFH_MIN_HOME_MINUTES - $ddr);

                [$p2, $p5] = $this->countDistanceSegments($logs, $homeLat, $homeLng);

                if ((bool) ($employee->wfh_whitelist ?? false) && $homeLat !== null && $homeLng !== null) {
                    $homeLabel = '';
                    if ($attendance) {
                        $inText = trim((string) ($attendance->address ?? ''));
                        if ($inText !== '' && $inText !== '-') {
                            $homeLabel = $inText;
                        } else {
                            $outText = trim((string) ($attendance->address_out ?? ''));
                            if ($outText !== '' && $outText !== '-') {
                                $homeLabel = $outText;
                            }
                        }
                    }

                    if ($homeLabel === '') {
                        $homeLabel = trim((string) $this->reverseGeocode($homeLat, $homeLng));
                    }
                    if ($homeLabel === '' || $homeLabel === '-') {
                        $homeLabel = 'Lokasi Rumah';
                    }
                    $lin = $homeLabel;
                    $lout = $homeLabel;
                } else {
                    [$lin, $lout] = $this->resolveCheckLocations($attendance, $logs);
                }
            }

            $rows[] = [
                'no' => $no++,
                'name' => $employee->name,
                'ddr' => $ddr,
                'dlr' => $dlr,
                'dp' => $dp,
                'kdr' => $kdr,
                'p2' => $p2,
                'p5' => $p5,
                'lin' => $lin,
                'lout' => $lout,
            ];
        }

        return $rows;
    }

    private function countDistanceSegments(Collection $logs, ?float $homeLat, ?float $homeLng): array
    {
        if ($homeLat === null || $homeLng === null || $logs->isEmpty()) {
            return [0, 0];
        }

        $p2 = 0;
        $p5 = 0;
        $currentMax = null;

        foreach ($logs as $log) {
            $distance = $this->haversineMeters($homeLat, $homeLng, (float) $log->latitude, (float) $log->longitude);
            $outside = $distance > self::HOME_RADIUS_METERS;

            if ($outside && $currentMax === null) {
                $currentMax = $distance;
            } elseif ($outside && $currentMax !== null && $distance > $currentMax) {
                $currentMax = $distance;
            } elseif (! $outside && $currentMax !== null) {
                if ($currentMax > 5000) {
                    $p5++;
                } elseif ($currentMax > 2000) {
                    $p2++;
                }
                $currentMax = null;
            }
        }

        if ($currentMax !== null) {
            if ($currentMax > 5000) {
                $p5++;
            } elseif ($currentMax > 2000) {
                $p2++;
            }
        }

        return [$p2, $p5];
    }

    private function resolveCheckLocations(?Attendance $attendance, Collection $logs): array
    {
        $lin = '-';
        $lout = '-';

        if ($attendance) {
            $inText = trim((string) ($attendance->address ?? ''));
            if ($inText !== '') {
                $lin = $inText;
            } elseif ($attendance->latitude !== null && $attendance->longitude !== null) {
                $lin = $this->reverseGeocode((float) $attendance->latitude, (float) $attendance->longitude);
            }

            $outText = trim((string) ($attendance->address_out ?? ''));
            if ($outText !== '') {
                $lout = $outText;
            } elseif (($attendance->latitude_out ?? null) !== null && ($attendance->longitude_out ?? null) !== null) {
                $lout = $this->reverseGeocode((float) $attendance->latitude_out, (float) $attendance->longitude_out);
            }
        }

        if ($lin === '-' && $logs->isNotEmpty()) {
            $first = $logs->first();
            $lin = $this->reverseGeocode((float) $first->latitude, (float) $first->longitude);
        }

        if ($lout === '-' && $logs->isNotEmpty()) {
            $last = $logs->last();
            $lout = $this->reverseGeocode((float) $last->latitude, (float) $last->longitude);
        }

        return [$lin, $lout];
    }
}
