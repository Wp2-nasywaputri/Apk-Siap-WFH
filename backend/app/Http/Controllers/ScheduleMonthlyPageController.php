<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\WorkShift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ScheduleMonthlyPageController extends Controller
{
    private function normalizeEmployeeName(Employee $employee): string
    {
        $name = strtoupper(trim((string) $employee->name));
        $name = preg_replace('/\s+/', ' ', $name) ?: $name;
        return $name;
    }

    private function defaultScheduleTypeFor(Employee $employee, Carbon $date, $holidays): string
    {
        $dateKey = $date->toDateString();
        if ($holidays->has($dateKey)) {
            return 'LIBUR';
        }

        $dow = (int) $date->dayOfWeekIso; // 1=Senin ... 7=Minggu

        if ($employee->isSecurity()) {
            $name = $this->normalizeEmployeeName($employee);

            if ($name === 'MAJID NURHIDAYAT') {
                return in_array($dow, [2, 4, 6, 7], true) ? 'WFO' : 'LIBUR';
            }

            if ($name === 'HERNA HERNAWAN') {
                return in_array($dow, [1, 3, 5, 7], true) ? 'WFO' : 'LIBUR';
            }

            return in_array($dow, [6, 7], true) ? 'LIBUR' : 'WFO';
        }

        if ($employee->isPramubakti()) {
            return $dow === 7 ? 'LIBUR' : 'WFO';
        }

        if (in_array($dow, [6, 7], true)) {
            return 'LIBUR';
        }

        return $dow === 5 ? 'WFH' : 'WFO';
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $now = Carbon::now();
        $year = (int) $request->input('year', $now->year);
        $month = (int) $request->input('month', $now->month);

        $data = $this->buildMatrixData($year, $month);
        $data['employees'] = $data['employees']->filter(fn ($emp) => ! $emp->isKomisioner())->values();

        return view('schedule.monthly', array_merge(['year' => $year, 'month' => $month], $data));
    }

    public function exportPdf(Request $request)
    {
        $this->ensureAdmin();

        $year = (int) $request->input('year', Carbon::now()->year);
        $month = (int) $request->input('month', Carbon::now()->month);

        $data = $this->buildMatrixData($year, $month);
        
        $data['employees'] = $data['employees']->filter(function ($emp) {
            return ! $emp->isSecurity() && ! $emp->isPramubakti();
        })->values();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('schedule.monthly_pdf', array_merge([
            'year' => $year,
            'month' => $month
        ], $data))->setPaper('a4', 'portrait');

        $fileName = 'jadwal_kerja_' . $year . '_' . str_pad($month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($fileName);
    }

    public function exportPdfSecurityPramubakti(Request $request)
    {
        $this->ensureAdmin();

        $year = (int) $request->input('year', Carbon::now()->year);
        $month = (int) $request->input('month', Carbon::now()->month);

        $data = $this->buildMatrixData($year, $month);
        $data['employees'] = $data['employees']
            ->filter(function ($emp) {
                return ($emp->isSecurity() || $emp->isPramubakti()) && ! $emp->isKomisioner();
            })
            ->values();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'schedule.monthly_pdf_security_pramubakti',
            array_merge(['year' => $year, 'month' => $month], $data)
        )->setPaper([0, 0, 595.28, 935.43], 'landscape');

        $fileName = 'jadwal_security_pramubakti_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($fileName);
    }

    public function exportExcel(Request $request)
    {
        $this->ensureAdmin();

        $year = (int) $request->input('year', Carbon::now()->year);
        $month = (int) $request->input('month', Carbon::now()->month);

        $data = $this->buildMatrixData($year, $month);
        $data['employees'] = $data['employees']->filter(function ($emp) {
            return ! $emp->isSecurity() && ! $emp->isPramubakti();
        })->values();

        $xlsxPath = $this->buildMonthlyScheduleXlsx(
            $year,
            $month,
            $data['employees'],
            $data['days'],
            $data['matrixType']
        );

        $fileName = 'jadwal_kerja_' . $year . '_' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.xlsx';

        return response()->streamDownload(function () use ($xlsxPath) {
            readfile($xlsxPath);
            @unlink($xlsxPath);
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function buildMatrixData(int $year, int $month): array
    {
        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->startOfDay();

        $employees = Employee::with('type')
            ->where('status', 'active')
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->get();

        $employeeIds = $employees->pluck('id')->all();

        $shifts = WorkShift::orderBy('shift_name')->get(['id', 'shift_name', 'check_in_time', 'check_out_time']);

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (Holiday $holiday) => $holiday->date->toDateString());

        $schedules = EmployeeSchedule::with('shift')->whereIn('employee_id', $employeeIds)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get();

        $scheduleMap = [];
        foreach ($schedules as $schedule) {
            $scheduleMap[$schedule->employee_id][$schedule->date->toDateString()] = $schedule;
        }

        $days = [];
        $dateKeys = [];
        for ($day = 1; $day <= $end->day; $day++) {
            $date = Carbon::create($year, $month, $day)->startOfDay();
            $dateKey = $date->toDateString();
            $isWeekend = in_array($date->dayOfWeekIso, [6, 7], true);
            $isHoliday = $holidays->has($dateKey);
            $days[] = [
                'day' => $day,
                'date' => $dateKey,
                'dow' => $date->dayOfWeekIso,
                'isWeekend' => $isWeekend,
                'isHoliday' => $isHoliday,
                'holidayLabel' => $isHoliday ? ($holidays->get($dateKey)?->description ?? '') : '',
            ];
            $dateKeys[] = $dateKey;
        }

        $employeesForSchedule = $employees->filter(fn (Employee $e) => ! $e->isKomisioner())->values();
        $nowTs = Carbon::now();
        $upsertRows = [];
        foreach ($employeesForSchedule as $employee) {
            foreach ($dateKeys as $dateKey) {
                $existing = $scheduleMap[$employee->id][$dateKey] ?? null;
                if ($existing) {
                    if ($existing->status === 'workday' && $existing->shift_id === null) {
                        $date = Carbon::parse($dateKey);
                        $defShiftId = $this->defaultShiftIdFor($employee, $date, $shifts);
                        if ($defShiftId !== null) {
                            $upsertRows[] = [
                                'employee_id' => (int) $employee->id,
                                'date' => $dateKey,
                                'shift_id' => (int) $defShiftId,
                                'is_wfh' => (bool) $existing->is_wfh,
                                'status' => (string) $existing->status,
                                'created_at' => $existing->created_at ?? $nowTs,
                                'updated_at' => $nowTs,
                            ];
                        }
                    }
                    continue;
                }

                $date = Carbon::parse($dateKey);
                $defaultType = $this->defaultScheduleTypeFor($employee, $date, $holidays);

                if ($defaultType === 'LIBUR') {
                    $upsertRows[] = [
                        'employee_id' => (int) $employee->id,
                        'date' => $dateKey,
                        'shift_id' => null,
                        'is_wfh' => false,
                        'status' => 'off',
                        'created_at' => $nowTs,
                        'updated_at' => $nowTs,
                    ];
                } elseif ($defaultType === 'TBL') {
                    $upsertRows[] = [
                        'employee_id' => (int) $employee->id,
                        'date' => $dateKey,
                        'shift_id' => null,
                        'is_wfh' => false,
                        'status' => 'study_assignment',
                        'created_at' => $nowTs,
                        'updated_at' => $nowTs,
                    ];
                } else {
                    $defShiftId = $this->defaultShiftIdFor($employee, $date, $shifts);
                    $upsertRows[] = [
                        'employee_id' => (int) $employee->id,
                        'date' => $dateKey,
                        'shift_id' => $defShiftId !== null ? (int) $defShiftId : null,
                        'is_wfh' => $defaultType === 'WFH',
                        'status' => 'workday',
                        'created_at' => $nowTs,
                        'updated_at' => $nowTs,
                    ];
                }
            }
        }

        if ($upsertRows !== []) {
            DB::table('employee_schedules')->upsert(
                $upsertRows,
                ['employee_id', 'date'],
                ['shift_id', 'is_wfh', 'status', 'updated_at']
            );

            $schedules = EmployeeSchedule::with('shift')->whereIn('employee_id', $employeeIds)
                ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
                ->get();

            $scheduleMap = [];
            foreach ($schedules as $schedule) {
                $scheduleMap[$schedule->employee_id][$schedule->date->toDateString()] = $schedule;
            }
        }

        $matrixType = [];
        $matrixShiftId = [];
        $matrixShiftLabel = [];
        foreach ($employees as $employee) {
            foreach ($dateKeys as $dateKey) {
                $existing = $scheduleMap[$employee->id][$dateKey] ?? null;
                if ($existing) {
                    if ($existing->status === 'off') {
                        $matrixType[$employee->id][$dateKey] = 'LIBUR';
                    } elseif ($existing->status === 'study_assignment') {
                        $matrixType[$employee->id][$dateKey] = 'TBL';
                    } else {
                        $matrixType[$employee->id][$dateKey] = $existing->is_wfh ? 'WFH' : 'WFO';
                    }
                    $matrixShiftId[$employee->id][$dateKey] = $existing->shift_id;
                    $matrixShiftLabel[$employee->id][$dateKey] = $existing->shift?->shift_name ?? '-';
                    continue;
                }

                $date = Carbon::parse($dateKey);
                $defaultType = $this->defaultScheduleTypeFor($employee, $date, $holidays);
                $matrixType[$employee->id][$dateKey] = $defaultType;

                if (in_array($defaultType, ['LIBUR', 'TBL'], true)) {
                    $matrixShiftId[$employee->id][$dateKey] = null;
                    $matrixShiftLabel[$employee->id][$dateKey] = '-';
                } else {
                    $defShiftId = $this->defaultShiftIdFor($employee, $date, $shifts);
                    $matrixShiftId[$employee->id][$dateKey] = $defShiftId;
                    $matrixShiftLabel[$employee->id][$dateKey] = $shifts->find($defShiftId)?->shift_name ?? '-';
                }
            }
        }

        return [
            'employees' => $employees,
            'days' => $days,
            'matrixType' => $matrixType,
            'matrixShiftId' => $matrixShiftId,
            'matrixShiftLabel' => $matrixShiftLabel,
            'shifts' => $shifts,
        ];
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'payload' => ['required', 'string'],
        ]);

        $year = (int) $data['year'];
        $month = (int) $data['month'];
        $payload = json_decode($data['payload'], true);

        if (!$payload) {
            return redirect()->back()->withErrors(['payload' => 'Data jadwal tidak valid atau kosong.']);
        }

        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth()->startOfDay();

        $holidays = Holiday::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn (Holiday $holiday) => $holiday->date->toDateString());

        $dateKeys = [];
        for ($day = 1; $day <= $end->day; $day++) {
            $dateKeys[] = Carbon::create($year, $month, $day)->toDateString();
        }
        $validDateKeys = array_flip($dateKeys);

        $shifts = WorkShift::orderBy('shift_name')->get(['id', 'shift_name', 'check_in_time', 'check_out_time']);
        $shiftIds = $shifts->pluck('id')->all();
        $shiftIdSet = array_fill_keys($shiftIds, true);

        $requestedEmployeeIds = array_map('intval', array_keys($payload));
        $employees = Employee::with('type')
            ->where('status', 'active')
            ->whereIn('id', $requestedEmployeeIds)
            ->get(['id', 'position', 'employee_type_id']);

        DB::transaction(function () use (
            $employees,
            $payload,
            $validDateKeys,
            $holidays,
            $shifts,
            $shiftIdSet
        ) {
            foreach ($employees as $employee) {
                $employeeId = (int) $employee->id;
                $perEmployeeData = $payload[(string) $employeeId] ?? $payload[$employeeId] ?? [];
                
                foreach ($validDateKeys as $dateKey => $_) {
                    $item = $perEmployeeData[$dateKey] ?? null;
                    $value = $item['t'] ?? null;
                    $requestedShiftId = $item['s'] ?? null;

                    if (! in_array($value, ['WFO', 'WFH', 'LIBUR', 'TBL'], true)) {
                        $date = Carbon::parse($dateKey);
                        $value = $this->defaultScheduleTypeFor($employee, $date, $holidays);
                    }

                    if ($value === 'LIBUR') {
                        EmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employeeId, 'date' => $dateKey],
                            ['shift_id' => null, 'is_wfh' => false, 'status' => 'off']
                        );
                    } elseif ($value === 'TBL') {
                        EmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employeeId, 'date' => $dateKey],
                            ['shift_id' => null, 'is_wfh' => false, 'status' => 'study_assignment']
                        );
                    } else {
                        $requestedShiftId = is_string($requestedShiftId) ? (int) $requestedShiftId : (is_int($requestedShiftId) ? $requestedShiftId : null);
                        $shiftId = ($requestedShiftId !== null && isset($shiftIdSet[$requestedShiftId]))
                            ? $requestedShiftId
                            : $this->defaultShiftIdFor($employee, Carbon::parse($dateKey), $shifts);

                        EmployeeSchedule::updateOrCreate(
                            ['employee_id' => $employeeId, 'date' => $dateKey],
                            [
                                'shift_id' => $shiftId,
                                'is_wfh' => $value === 'WFH',
                                'status' => 'workday',
                            ]
                        );
                    }
                }
            }
        });

        return redirect()
            ->route('schedule.monthly.index', ['year' => $year, 'month' => $month])
            ->with('status', 'Jadwal bulanan berhasil disimpan.');
    }

    public function deleteMonth(Request $request)
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'force' => ['nullable', 'boolean'],
        ]);

        $year = (int) $data['year'];
        $month = (int) $data['month'];
        $force = (bool) ($data['force'] ?? false);

        $start = Carbon::create($year, $month, 1)->startOfMonth()->toDateString();
        $end = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        $hasSchedule = EmployeeSchedule::whereBetween('date', [$start, $end])->exists();
        if (! $hasSchedule) {
            return redirect()
                ->route('schedule.monthly.index', ['year' => $year, 'month' => $month])
                ->withErrors(['delete' => 'Jadwal Belum di Buat.']);
        }

        $hasAttendance = Attendance::whereBetween('date', [$start, $end])->exists();
        if ($hasAttendance && ! $force) {
            return redirect()
                ->route('schedule.monthly.index', ['year' => $year, 'month' => $month])
                ->with('delete_confirm', true)
                ->with('delete_year', $year)
                ->with('delete_month', $month);
        }

        DB::transaction(function () use ($start, $end) {
            EmployeeSchedule::whereBetween('date', [$start, $end])->delete();
        });

        return redirect()
            ->route('schedule.monthly.index', ['year' => $year, 'month' => $month])
            ->with('status', 'Jadwal bulanan berhasil dihapus.');
    }

    private function ensureAdmin(): void
    {
        $user = auth()->user();
        if (! $user || ! $user->isAdmin()) {
            abort(403);
        }
    }

    private function defaultShiftIdFor(Employee $employee, Carbon $date, $shifts): ?int
    {
        if ($shifts->isEmpty()) {
            return null;
        }

        $name = $this->normalizeEmployeeName($employee);

        $typeName = strtoupper((string) optional($employee->type)->name);
        $position = strtolower((string) $employee->position);

        $findByName = function (string $needle) use ($shifts): ?int {
            $needle = strtolower($needle);
            $match = $shifts->first(function ($shift) use ($needle) {
                return str_contains(strtolower((string) $shift->shift_name), $needle);
            });
            return $match?->id;
        };

        if ($employee->isPramubakti() && $date->dayOfWeekIso === 6) {
            if ($name === 'EGI INDRA PERMANA') {
                return $findByName('sore') ?? $findByName('siang') ?? $findByName('pramu') ?? $shifts->first()->id;
            }

            if ($name === 'DANI ARIEF RAJASAWARDANA') {
                return $findByName('pramu') ?? $shifts->first()->id;
            }
        }

        if (str_contains($position, 'satpam') || str_contains($position, 'sat security') || str_contains($position, 'security')) {
            $id = $findByName('satpam') ?? $findByName('security');
            if ($id !== null) {
                return $id;
            }
        }

        if (str_contains($position, 'pramu')) {
            $id = $findByName('pramu');
            if ($id !== null) {
                return $id;
            }
        }

        if ($typeName === 'ASN') {
            if ($date->dayOfWeekIso === 5) {
                return $findByName('jumat') ?? $findByName('asn') ?? $shifts->first()->id;
            }
            return $findByName('asn') ?? $shifts->first()->id;
        }

        return $findByName('non asn') ?? $shifts->first()->id;
    }

    private function buildMonthlyScheduleXlsx(int $year, int $month, $employees, array $days, array $matrixType): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'schedule_monthly_');
        $xlsxPath = $tmp . '.xlsx';
        @unlink($tmp);

        $zip = new \ZipArchive();
        $ok = $zip->open($xlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        if ($ok !== true) {
            throw new \RuntimeException('Gagal membuat file Excel.');
        }

        $escape = function (string $value): string {
            return htmlspecialchars($value, ENT_XML1 | ENT_COMPAT, 'UTF-8');
        };

        $colLetter = function (int $index): string {
            $letters = '';
            while ($index > 0) {
                $mod = ($index - 1) % 26;
                $letters = chr(65 + $mod) . $letters;
                $index = (int) (($index - 1) / 26);
            }
            return $letters;
        };

        $cellInline = function (string $ref, string $text, int $styleIndex): string {
            $t = htmlspecialchars($text, ENT_XML1 | ENT_COMPAT, 'UTF-8');
            return '<c r="' . $ref . '" t="inlineStr" s="' . $styleIndex . '"><is><t xml:space="preserve">' . $t . '</t></is></c>';
        };

        $cellNumber = function (string $ref, int $value, int $styleIndex): string {
            return '<c r="' . $ref . '" t="n" s="' . $styleIndex . '"><v>' . $value . '</v></c>';
        };

        $dayCount = count($days);
        $lastColIndex = 2 + $dayCount;
        $lastCol = $colLetter($lastColIndex);

        $title1 = 'JADWAL KERJA BAWASLU KABUPATEN MAJALENGKA';
        $title2 = 'BULAN ' . strtoupper(Carbon::create($year, $month, 1)->translatedFormat('F Y'));

        $rowXml = [];
        $rowXml[] = '<row r="1" ht="18" customHeight="1">' . $cellInline('A1', $title1, 1) . '</row>';
        $rowXml[] = '<row r="2" ht="16" customHeight="1">' . $cellInline('A2', $title2, 2) . '</row>';
        $rowXml[] = '<row r="3" ht="6" customHeight="1"></row>';

        $headerRow1 = 5;
        $headerRow2 = 6;
        $startDataRow = 7;

        $rowXml[] = '<row r="4" ht="6" customHeight="1"></row>';

        $row5 = [];
        $row5[] = $cellInline('A' . $headerRow1, 'No', 3);
        $row5[] = $cellInline('B' . $headerRow1, 'NAMA', 3);
        $row5[] = $cellInline('C' . $headerRow1, 'Tanggal', 3);
        $rowXml[] = '<row r="' . $headerRow1 . '" ht="14.2" customHeight="1">' . implode('', $row5) . '</row>';

        $row6 = [];
        foreach ($days as $i => $d) {
            $col = $colLetter(3 + $i);
            $row6[] = $cellNumber($col . $headerRow2, (int) $d['day'], 3);
        }
        $rowXml[] = '<row r="' . $headerRow2 . '" ht="14.2" customHeight="1">' . implode('', $row6) . '</row>';

        foreach ($employees as $idx => $employee) {
            $excelRow = $startDataRow + $idx;
            $cells = [];
            $cells[] = $cellNumber('A' . $excelRow, $idx + 1, 5);
            $cells[] = $cellInline('B' . $excelRow, strtoupper((string) $employee->name), 4);

            foreach ($days as $i => $d) {
                $dateKey = $d['date'];
                $type = $matrixType[$employee->id][$dateKey] ?? 'WFO';
                $style = 10;
                if ($type === 'WFO') {
                    $style = 6;
                } elseif ($type === 'WFH') {
                    $style = 7;
                } elseif ($type === 'LIBUR') {
                    $style = 8;
                } elseif ($type === 'TBL') {
                    $style = 9;
                }

                $col = $colLetter(3 + $i);
                $cells[] = $cellInline($col . $excelRow, '', $style);
            }

            $rowXml[] = '<row r="' . $excelRow . '" ht="13.6" customHeight="1">' . implode('', $cells) . '</row>';
        }

        $colsXmlParts = [];
        $colsXmlParts[] = '<col min="1" max="1" width="4" customWidth="1"/>';
        $colsXmlParts[] = '<col min="2" max="2" width="25" customWidth="1"/>';
        if ($lastColIndex >= 3) {
            $colsXmlParts[] = '<col min="3" max="' . $lastColIndex . '" width="2.2" customWidth="1"/>';
        }
        $colsXml = implode('', $colsXmlParts);

        $mergeCells = [];
        $mergeCells[] = '<mergeCell ref="A1:' . $lastCol . '1"/>';
        $mergeCells[] = '<mergeCell ref="A2:' . $lastCol . '2"/>';
        $mergeCells[] = '<mergeCell ref="A' . $headerRow1 . ':A' . $headerRow2 . '"/>';
        $mergeCells[] = '<mergeCell ref="B' . $headerRow1 . ':B' . $headerRow2 . '"/>';
        $mergeCells[] = '<mergeCell ref="C' . $headerRow1 . ':' . $lastCol . $headerRow1 . '"/>';

        $lastRow = $startDataRow + max(0, count($employees) - 1);
        $lastRow = max($lastRow, $headerRow2);

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<dimension ref="A1:' . $lastCol . $lastRow . '"/>'
            . '<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . '<cols>' . $colsXml . '</cols>'
            . '<sheetData>' . implode('', $rowXml) . '</sheetData>'
            . '<mergeCells count="' . count($mergeCells) . '">'
            . implode('', $mergeCells)
            . '</mergeCells>'
            . '</worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="10"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="12"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="10"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            . '</fonts>'
            . '<fills count="7">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF2F2F2"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF38761D"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFFF00"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFF0000"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF0000FF"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="11">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="6" borderId="1" xfId="0" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        $contentTypesXml = implode('', [
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>',
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">',
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>',
            '<Default Extension="xml" ContentType="application/xml"/>',
            '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>',
            '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>',
            '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>',
            '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>',
            '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>',
            '</Types>',
        ]);

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="' . $escape('Jadwal Bulanan') . '" sheetId="1" r:id="rId1"/>'
            . '</sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $coreXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" '
            . 'xmlns:dc="http://purl.org/dc/elements/1.1/" '
            . 'xmlns:dcterms="http://purl.org/dc/terms/" '
            . 'xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:title>' . $escape($title1) . '</dc:title>'
            . '<dc:creator>Absensi</dc:creator>'
            . '<cp:lastModifiedBy>Absensi</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . $escape(Carbon::now()->toIso8601String()) . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . $escape(Carbon::now()->toIso8601String()) . '</dcterms:modified>'
            . '</cp:coreProperties>';

        $appXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" '
            . 'xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>Absensi</Application>'
            . '</Properties>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $relsXml);
        $zip->addFromString('docProps/core.xml', $coreXml);
        $zip->addFromString('docProps/app.xml', $appXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();

        return $xlsxPath;
    }
}
