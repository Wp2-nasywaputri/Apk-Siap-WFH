@extends('layouts.app')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
    @endphp

    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="h4 mb-1">Dashboard Absensi</h1>
            <div class="text-muted" style="font-size: 0.9rem;">Ringkasan harian, tren, dan rekap performance</div>
        </div>
        @if($isAdmin)
            <div class="d-flex gap-2 flex-wrap justify-content-end">
                <a href="{{ route('attendances.index', ['from' => now()->toDateString(), 'to' => now()->toDateString()]) }}" class="btn btn-sm btn-outline-primary">Rekap Hari Ini</a>
                <a href="{{ route('reports.wfh_daily.pdf', ['date' => now()->toDateString()]) }}" class="btn btn-sm btn-outline-danger">WFH Harian PDF</a>
                <a href="{{ route('reports.wfh_daily.excel', ['date' => now()->toDateString()]) }}" class="btn btn-sm btn-outline-success">WFH Harian Excel</a>
                <a href="{{ route('settings.performance') }}" class="btn btn-sm btn-outline-secondary">Pengaturan</a>
            </div>
        @endif
    </div>

    <style>
        .kpi-card { border: 0; box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06); }
        .kpi-label { font-size: 0.8rem; color: #6c757d; }
        .kpi-value { font-size: 1.4rem; font-weight: 700; }
        .muted-mini { font-size: 0.78rem; color: #6c757d; }
        .svg-legend { display: flex; gap: 10px; flex-wrap: wrap; }
        .svg-dot { display: inline-flex; align-items: center; gap: 6px; font-size: 0.8rem; color: #495057; }
        .svg-dot i { width: 10px; height: 10px; border-radius: 999px; display: inline-block; }
    </style>

    <div class="row g-3 mb-3">
        <div class="col-md-2 col-6">
            <div class="card kpi-card">
                <div class="card-body">
                    <div class="kpi-label secret-trigger" style="cursor: pointer; user-select: none;">Total Pegawai</div>
                    <div class="kpi-value">{{ $summary['total_employees'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card">
                <div class="card-body">
                    <div class="kpi-label">Hadir Hari Ini</div>
                    <div class="kpi-value text-success">{{ $summary['present_today'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card">
                <div class="card-body">
                    <div class="kpi-label">Terlambat Hari Ini</div>
                    <div class="kpi-value" style="color:#fd7e14;">{{ $summary['late_today'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card">
                <div class="card-body">
                    <div class="kpi-label">Belum Hadir (Workday)</div>
                    <div class="kpi-value text-secondary">{{ $summary['absent_today'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card">
                <div class="card-body">
                    <div class="kpi-label">WFH Hari Ini</div>
                    <div class="kpi-value text-primary">{{ data_get($dashboard, 'kpi.wfh_today', 0) }}</div>
                    <div class="muted-mini">Jadwal WFH atau absen mobile</div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card">
                <div class="card-body">
                    <div class="kpi-label">Koreksi Pending</div>
                    <div class="kpi-value text-danger">{{ data_get($dashboard, 'kpi.pending_corrections', 0) }}</div>
                    <div class="muted-mini">
                        <a href="{{ route('leaves.index') }}" class="text-decoration-none">Buka Izin & Koreksi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!empty($dashboard))
        <div class="row g-3 mb-3">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <div>
                                <div class="fw-semibold">Tren {{ $dashboard['range_days'] }} Hari Terakhir</div>
                                <div class="text-muted" style="font-size:0.85rem;">Dasar: workday (jadwal) | Garis: jumlah WFH</div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                                <form method="get" class="d-flex align-items-center gap-1">
                                    <input type="hidden" name="year" value="{{ $year }}">
                                    <input type="hidden" name="month" value="{{ $month }}">
                                    @if(!empty($employeeId))
                                        <input type="hidden" name="employee_id" value="{{ $employeeId }}">
                                    @endif
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Range hari">
                                        <button type="submit" name="range_days" value="7" class="btn btn-outline-secondary @if(($dashboard['range_days'] ?? 14) == 7) active @endif">7 hari</button>
                                        <button type="submit" name="range_days" value="14" class="btn btn-outline-secondary @if(($dashboard['range_days'] ?? 14) == 14) active @endif">14 hari</button>
                                        <button type="submit" name="range_days" value="30" class="btn btn-outline-secondary @if(($dashboard['range_days'] ?? 14) == 30) active @endif">30 hari</button>
                                    </div>
                                </form>
                                <div class="svg-legend">
                                    <span class="svg-dot"><i style="background:#198754;"></i> Hadir</span>
                                    <span class="svg-dot"><i style="background:#fd7e14;"></i> Terlambat</span>
                                    <span class="svg-dot"><i style="background:#adb5bd;"></i> Belum Hadir</span>
                                    <span class="svg-dot"><i style="background:#0d6efd;"></i> WFH</span>
                                </div>
                            </div>
                        </div>

                        @php
                            $trend = $dashboard['trend'] ?? [];
                            $count = count($trend);
                            $w = 1000;
                            $h = 260;
                            $padX = 34;
                            $padTop = 18;
                            $padBottom = 44;
                            $chartH = $h - $padTop - $padBottom;
                            $gap = 6;
                            $barW = $count > 0 ? (($w - ($padX * 2) - ($gap * ($count - 1))) / $count) : 0;
                            $maxVal = max(1, (int) ($dashboard['chart_max'] ?? 1));
                        @endphp

                        <div class="w-100" style="overflow-x:auto;">
                            <svg viewBox="0 0 {{ $w }} {{ $h }}" style="min-width: 680px; width:100%; height: 260px;">
                                @for($i = 0; $i <= 4; $i++)
                                    @php $y = $padTop + ($chartH * ($i / 4)); @endphp
                                    <line x1="{{ $padX }}" y1="{{ $y }}" x2="{{ $w - $padX }}" y2="{{ $y }}" stroke="#e9ecef" stroke-width="1"></line>
                                @endfor

                                @php
                                    $points = [];
                                @endphp
                                @foreach($trend as $i => $d)
                                    @php
                                        $x = $padX + ($i * ($barW + $gap));
                                        $scale = $chartH / $maxVal;
                                        $hAbsent = round(($d['absent'] ?? 0) * $scale, 2);
                                        $hPresent = round(($d['present'] ?? 0) * $scale, 2);
                                        $hLate = round(($d['late'] ?? 0) * $scale, 2);
                                        $bottom = $padTop + $chartH;
                                        $yAbsent = $bottom - $hAbsent;
                                        $yPresent = $yAbsent - $hPresent;
                                        $yLate = $yPresent - $hLate;
                                        $cx = $x + ($barW / 2);
                                        $yWfh = $bottom - (($d['wfh'] ?? 0) * $scale);
                                        $points[] = $cx . ',' . $yWfh;
                                        $showLabel = $count <= 16 ? true : ($i % 2 === 0);
                                    @endphp
                                    <g class="trend-day" data-date="{{ $d['date'] }}" style="cursor: pointer;">
                                        <title>{{ $d['date'] }} | Workday: {{ $d['workday'] ?? 0 }} | Hadir: {{ $d['present'] ?? 0 }} | Terlambat: {{ $d['late'] ?? 0 }} | Belum Hadir: {{ $d['absent'] ?? 0 }} | WFH: {{ $d['wfh'] ?? 0 }}</title>
                                        <rect x="{{ $x }}" y="{{ $yAbsent }}" width="{{ $barW }}" height="{{ $hAbsent }}" fill="#adb5bd" rx="3"></rect>
                                        <rect x="{{ $x }}" y="{{ $yPresent }}" width="{{ $barW }}" height="{{ $hPresent }}" fill="#198754" rx="3"></rect>
                                        <rect x="{{ $x }}" y="{{ $yLate }}" width="{{ $barW }}" height="{{ $hLate }}" fill="#fd7e14" rx="3"></rect>
                                        @if($showLabel)
                                            <text x="{{ $cx }}" y="{{ $h - 20 }}" text-anchor="middle" font-size="11" fill="#6c757d">{{ $d['label'] }}</text>
                                        @endif
                                        <rect x="{{ $x }}" y="{{ $padTop }}" width="{{ $barW }}" height="{{ $chartH }}" fill="transparent"></rect>
                                    </g>
                                @endforeach

                                <polyline points="{{ implode(' ', $points) }}" fill="none" stroke="#0d6efd" stroke-width="2"></polyline>
                                @foreach($trend as $i => $d)
                                    @php
                                        $x = $padX + ($i * ($barW + $gap));
                                        $scale = $chartH / $maxVal;
                                        $bottom = $padTop + $chartH;
                                        $cx = $x + ($barW / 2);
                                        $yWfh = $bottom - (($d['wfh'] ?? 0) * $scale);
                                    @endphp
                                    <circle cx="{{ $cx }}" cy="{{ $yWfh }}" r="2.5" fill="#0d6efd"></circle>
                                @endforeach
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Butuh Tindakan (Hari Ini)</div>
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Belum checkout</span>
                                <span class="badge bg-warning text-dark">{{ $dashboard['kpi']['missing_checkout_today'] ?? 0 }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Foto masuk kosong</span>
                                <span class="badge bg-secondary">{{ $dashboard['kpi']['missing_selfie_in_today'] ?? 0 }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Foto pulang kosong</span>
                                <span class="badge bg-secondary">{{ $dashboard['kpi']['missing_selfie_out_today'] ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('attendances.index', ['from' => $dashboard['today'], 'to' => $dashboard['today']]) }}" class="btn btn-sm btn-outline-primary w-100">Buka Rekap Harian</a>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Antrian Cepat</div>
                        <div class="list-group list-group-flush">
                            @php
                                $items = [];
                                foreach (($dashboard['needs_action']['missing_checkout'] ?? []) as $a) { $items[] = ['type' => 'Belum checkout', 'badge' => 'bg-warning text-dark', 'a' => $a]; }
                                foreach (($dashboard['needs_action']['missing_selfie_in'] ?? []) as $a) { $items[] = ['type' => 'Foto masuk kosong', 'badge' => 'bg-secondary', 'a' => $a]; }
                                foreach (($dashboard['needs_action']['missing_selfie_out'] ?? []) as $a) { $items[] = ['type' => 'Foto pulang kosong', 'badge' => 'bg-secondary', 'a' => $a]; }
                                $items = array_slice($items, 0, 10);
                            @endphp
                            @forelse($items as $it)
                                @php $a = $it['a']; @endphp
                                <div class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="me-2">
                                        <div class="fw-semibold" style="font-size:0.9rem;">{{ optional($a->employee)->name ?? '-' }}</div>
                                        <div class="text-muted" style="font-size:0.8rem;">
                                            {{ optional($a->check_in)->format('H:i') ?? '-' }} → {{ optional($a->check_out)->format('H:i') ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge {{ $it['badge'] }}">{{ $it['type'] }}</span>
                                        @if(!empty($dashboard['is_super_admin']))
                                            <div class="mt-1">
                                                <a href="{{ route('attendances.edit', $a) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-muted">Tidak ada antrian</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Top Terlambat (Periode {{ str_pad((string) $month, 2, '0', STR_PAD_LEFT) }}/{{ $year }})</div>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0">
                                <thead>
                                <tr>
                                    <th>Pegawai</th>
                                    <th class="text-end">Telat (x)</th>
                                    <th class="text-end">Menit</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse(($dashboard['top']['late'] ?? []) as $row)
                                    @php $employee = $employees[$row['employee_id']] ?? null; @endphp
                                    <tr>
                                        <td>{{ $employee?->name ?? '-' }}</td>
                                        <td class="text-end">{{ $row['late_count'] ?? 0 }}</td>
                                        <td class="text-end">{{ $row['total_late_minutes'] ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Top Alpa (Periode {{ str_pad((string) $month, 2, '0', STR_PAD_LEFT) }}/{{ $year }})</div>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0">
                                <thead>
                                <tr>
                                    <th>Pegawai</th>
                                    <th class="text-end">Alpa (hari)</th>
                                    <th class="text-end">Tidak absen (x)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse(($dashboard['top']['alpa'] ?? []) as $row)
                                    @php $employee = $employees[$row['employee_id']] ?? null; @endphp
                                    <tr>
                                        <td>{{ $employee?->name ?? '-' }}</td>
                                        <td class="text-end">{{ $row['alpa_count'] ?? 0 }}</td>
                                        <td class="text-end">{{ $row['missing_attendance_count'] ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="fw-semibold">Rekap Performance & Tukin</div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('performance.export', ['year' => $year, 'month' => $month, 'employee_id' => $employeeId]) }}" class="btn btn-sm btn-outline-success">Export CSV</a>
                </div>
            </div>

            <form method="get" class="row g-2 mt-2">
                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="year" value="{{ $year }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Bulan</label>
                    <input type="number" name="month" value="{{ $month }}" class="form-control" min="1" max="12">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pegawai</label>
                    <select name="employee_id" class="form-select">
                        <option value="">Semua Pegawai</option>
                        @foreach($employees as $id => $employee)
                            <option value="{{ $id }}" @if($employeeId == $id) selected @endif>{{ $employee->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 align-self-end">
                    <button type="submit" class="btn btn-outline-secondary w-100">Hitung Ulang</button>
                </div>
                <div class="col-md-3 align-self-end text-end">
                    <a href="{{ route('settings.performance') }}" class="btn btn-link">Pengaturan Potongan</a>
                </div>
            </form>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Pegawai</th>
                        <th>Jenis Pegawai</th>
                        <th>Telat (x)</th>
                        <th>Pulang Cepat (x)</th>
                        <th>Tidak Absen (x)</th>
                        <th>Alpa (hari)</th>
                        <th>Total Telat (menit)</th>
                        <th>Absen (hari)</th>
                        <th>Lembur (menit)</th>
                        <th>Potongan (%)</th>
                        <th>Dasar Potong Tukin</th>
                        <th>Potongan (Rp)</th>
                        <th>Diterima</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($results as $row)
                        @php
                            $employee = $employees[$row['employee_id']] ?? null;
                        @endphp
                        <tr>
                            <td>
                                @if($employee)
                                    <a href="{{ route('employees.show', $employee) }}">
                                        {{ $employee->name }}
                                    </a>
                                @endif
                            </td>
                            <td>{{ $row['employee_type_name'] ?? $employee?->type?->name }}</td>
                            <td class="text-end">{{ $row['late_count'] }}</td>
                            <td class="text-end">{{ $row['early_leave_count'] }}</td>
                            <td class="text-end">{{ $row['missing_attendance_count'] }}</td>
                            <td class="text-end">{{ $row['alpa_count'] }}</td>
                            <td class="text-end">{{ $row['total_late_minutes'] }}</td>
                            <td class="text-end">{{ $row['total_absent_days'] }}</td>
                            <td class="text-end">{{ $row['total_overtime_minutes'] }}</td>
                            <td class="text-end">
                                <span class="badge bg-danger" data-bs-toggle="tooltip" data-bs-html="true"
                                      title="TL1: {{ $row['penalty_breakdown']['tl1'] }}%<br>TL2: {{ $row['penalty_breakdown']['tl2'] }}%<br>TL3: {{ $row['penalty_breakdown']['tl3'] }}%<br>Pulang Cepat: {{ $row['penalty_breakdown']['early_leave'] }}%<br>Lupa Absen: {{ $row['penalty_breakdown']['forget'] }}%<br>Alpa: {{ $row['penalty_breakdown']['alpa'] }}%<br>Sakit: {{ $row['penalty_breakdown']['sick'] }}%<br>CLTN: {{ $row['penalty_breakdown']['unpaid'] }}%<br>Tugas Belajar: {{ $row['penalty_breakdown']['study_assignment'] }}%">
                                    {{ number_format(array_sum($row['penalty_breakdown']), 2) }}%
                                </span>
                            </td>
                            <td class="text-end">{{ number_format($row['base_amount'] ?? ($row['base_allowance'] ?? 0), 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($row['deduction'], 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($row['total_allowance'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">Belum ada data performance untuk periode ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const trigger = document.querySelector('.secret-trigger');
            if (trigger) {
                let pressTimer;
                
                // Event untuk desktop/mobile
                trigger.addEventListener('mousedown', startPress);
                trigger.addEventListener('touchstart', startPress);
                
                trigger.addEventListener('mouseup', cancelPress);
                trigger.addEventListener('mouseleave', cancelPress);
                trigger.addEventListener('touchend', cancelPress);
                trigger.addEventListener('touchcancel', cancelPress);

                function startPress(e) {
                    // Hanya deteksi long press selama 2 detik
                    pressTimer = window.setTimeout(function() {
                        window.location.href = '{{ route('secret.wfh.tools') }}';
                    }, 2000);
                }

                function cancelPress(e) {
                    clearTimeout(pressTimer);
                }
            }

            const baseUrl = '{{ route('attendances.index') }}';
            const employeeId = @json($employeeId);
            document.querySelectorAll('.trend-day').forEach(function (el) {
                el.addEventListener('click', function () {
                    const date = el.getAttribute('data-date');
                    if (!date) return;
                    let url = baseUrl + '?from=' + encodeURIComponent(date) + '&to=' + encodeURIComponent(date);
                    if (employeeId) {
                        url += '&employee_id=' + encodeURIComponent(employeeId);
                    }
                    window.location.href = url;
                });
            });
        });
    </script>
@endsection
