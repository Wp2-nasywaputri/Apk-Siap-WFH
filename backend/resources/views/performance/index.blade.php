@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Rekap Performance & Tukin</h1>

    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted secret-trigger" style="font-size: 0.8rem; cursor: pointer; user-select: none;">Total Pegawai</div>
                    <div class="h4 mb-0">{{ $summary['total_employees'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted" style="font-size: 0.8rem;">Hadir Hari Ini</div>
                    <div class="h4 mb-0">{{ $summary['present_today'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted" style="font-size: 0.8rem;">Telat Hari Ini</div>
                    <div class="h4 mb-0">{{ $summary['late_today'] ?? 0 }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted" style="font-size: 0.8rem;">Belum Hadir (Workday)</div>
                    <div class="h4 mb-0">{{ $summary['absent_today'] ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <form method="get" class="row g-2 mb-3">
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
            <a href="{{ route('performance.export', ['year' => $year, 'month' => $month, 'employee_id' => $employeeId]) }}"
               class="btn btn-outline-success ms-2">Export CSV</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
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
        });
    </script>
@endsection
