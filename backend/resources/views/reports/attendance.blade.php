@extends('layouts.app')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
    @endphp
    <h1 class="h4 mb-3">Daftar Hadir Pegawai</h1>

    <form method="get" class="row g-2 mb-3" id="attendanceFilterForm">
        <!-- Pegawai Detail Report (Existing) -->
        <div class="col-md-3">
            <label class="form-label">Pegawai</label>
            @if($isAdmin)
                <select name="employee_id" id="employee_id" class="form-select">
                    <option value="">Pilih Pegawai (Untuk Detail)</option>
                    @foreach($employees as $item)
                        <option value="{{ $item->id }}" @if($employeeId == $item->id) selected @endif>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            @else
                <input type="text" class="form-control"
                       value="{{ optional($employees->first())->name ?? 'Tidak ada data pegawai' }}"
                       disabled>
            @endif
        </div>
        <div class="col-md-2">
            <label class="form-label">Tahun</label>
            <input type="number" name="year" id="year" value="{{ $year }}" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Bulan</label>
            <input type="number" name="month" id="month" value="{{ $month }}" class="form-control" min="1" max="12" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Aturan Telat</label>
            @php $selectedLateRule = $lateRule ?? 'legacy'; @endphp
            <select name="late_rule" class="form-select">
                <option value="legacy" @selected($selectedLateRule === 'legacy')>Aturan Lama</option>
                <option value="new_0930" @selected(in_array($selectedLateRule, ['new', 'new_0930', '0930', 'cutoff_0930'], true))>Aturan Baru (Cutoff 09:30)</option>
            </select>
        </div>
        <div class="col-md-2 align-self-end">
            <button type="submit" class="btn btn-outline-secondary w-100">Tampilkan Detail</button>
        </div>
        <div class="col-md-3 align-self-end text-end">
            <button type="button" id="downloadPdfBtn" class="btn btn-outline-primary">Unduh PDF Detail</button>
            <button type="button" id="downloadExcelBtn" class="btn btn-outline-success">Unduh Excel Detail</button>
        </div>

        @if($isAdmin)
            <div class="col-12 mt-4">
                <h2 class="h6 mb-3 border-bottom pb-2">Laporan Rekapitulasi (Admin)</h2>
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Rekap Harian</label>
                        <input type="date" id="recap_date" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-8 align-self-end">
                        <div class="btn-group w-100">
                            <button type="button" class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="bi bi-file-earmark-bar-graph"></i> Export Rekap Harian
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="downloadRecap('daily', 'pdf')">Rekap Harian (PDF)</a></li>
                                <li><a class="dropdown-item" href="#" onclick="downloadRecap('daily', 'excel')">Rekap Harian (Excel)</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" onclick="downloadRecap('wfh_daily', 'pdf')">Rekap WFH Harian (PDF)</a></li>
                                <li><a class="dropdown-item" href="#" onclick="downloadRecap('wfh_daily', 'excel')">Rekap WFH Harian (Excel)</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mt-2">
                    <div class="col-md-4">
                        <label class="form-label">Bulan Rekap Bulanan</label>
                        <input type="month" id="recap_month" class="form-control" value="{{ date('Y-m') }}">
                    </div>
                    <div class="col-md-8 align-self-end">
                        <div class="btn-group w-100">
                            <button type="button" class="btn btn-outline-info dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="bi bi-calendar-check"></i> Export Rekap WFH Bulanan
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="downloadRecap('wfh_monthly', 'pdf')">Rekap WFH Bulanan (PDF)</a></li>
                                <li><a class="dropdown-item" href="#" onclick="downloadRecap('wfh_monthly', 'excel')">Rekap WFH Bulanan (Excel)</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" onclick="downloadRecap('meal_allowance', 'pdf')">Rekap Uang Makan (PDF)</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="row g-2 mt-3">
                    <div class="col-md-3">
                        <label class="form-label">Dari</label>
                        <input type="date" id="edit_start_date" class="form-control" value="{{ date('Y-m-01') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sampai</label>
                        <input type="date" id="edit_end_date" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-2 align-self-end">
                        <a href="#" id="btnEditingPdf" class="btn btn-outline-warning w-100">Export Editing (PDF)</a>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pegawai (opsional)</label>
                        <select id="edit_employee_id" class="form-select">
                            <option value="">Semua Pegawai</option>
                            @foreach($employees as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-2 mt-2">
                    <div class="col-md-3">
                        <label class="form-label">Dari</label>
                        <input type="date" id="issue_start_date" class="form-control" value="{{ date('Y-m-01') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sampai</label>
                        <input type="date" id="issue_end_date" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-2 align-self-end">
                        <a href="#" id="btnIssuesPdf" class="btn btn-outline-danger w-100">Export Bermasalah (PDF)</a>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pegawai (opsional)</label>
                        <select id="issue_employee_id" class="form-select">
                            <option value="">Semua Pegawai</option>
                            @foreach($employees as $item)
                                @if($item->isAsn() || $item->isPppk())
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        @else
            <div class="col-12 mt-4">
                <h2 class="h6 mb-3 border-bottom pb-2">Rekap Harian (Saya)</h2>
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal</label>
                        <input type="date" id="self_recap_date" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-8 align-self-end">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-danger" id="selfRecapPdfBtn">Unduh PDF</button>
                            <button type="button" class="btn btn-outline-success" id="selfRecapExcelBtn">Unduh Excel</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </form>

    @if($employee)
        <div class="card">
            <div class="card-body">
                <div class="mb-2">
                    <strong>Nama</strong> : {{ $employee->name }}
                </div>
                <div class="mb-2">
                    <strong>Periode</strong> : {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
                </div>

                @php
                    $statusColors = [
                        'DL' => '#FFFF00', // Kuning
                        'SAKIT' => '#008000', // Hijau
                        'IZIN' => '#ADD8E6', // Biru Muda
                        'WFH' => '#00008B', // Biru Tua
                        'CUTI' => '#FFA500', // Orange
                        'PULANG CEPAT' => '#FFC0CB', // Pink
                        'IZIN MASUK TERLAMBAT' => '#800080', // Ungu
                        'TL-1' => '#FF8C00', // DarkOrange
                        'TL-2' => '#FF8C00', // DarkOrange
                        'TERLAMBAT' => '#FF8C00', // DarkOrange
                        'TIDAK ABSEN MASUK' => '#000000', // Hitam
                        'TIDAK ABSEN PULANG' => '#808080', // Abu-Abu
                        'ALPA' => '#FF0000', // Merah
                        'TANPA KETERANGAN' => '#FF0000', // Merah
                        'LIBUR' => '#e0e0e0',
                        'LIBUR WEEKEND' => '#f2f2f2',
                        'SECURITY_HADIR' => '#0d6efd',
                        'PRAMUBAKTI_HADIR' => '#6f42c1',
                    ];

                    $statusDisplayMap = [
                        'MASUK TERLAMBAT > 2 JAM' => 'IZIN MASUK TERLAMBAT',
                        'PULANG CEPAT' => 'IZIN PULANG CEPAT',
                    ];

                    $statusAsLabel = [
                        'DL',
                        'SAKIT',
                        'IZIN',
                        'CUTI',
                        'TANPA KETERANGAN',
                        'ALPA',
                        'IZIN MASUK TERLAMBAT',
                        'TL-1',
                        'TL-2',
                        'TERLAMBAT',
                        'PULANG CEPAT',
                        'WFH',
                        'SECURITY_HADIR',
                        'PRAMUBAKTI_HADIR',
                    ];
                @endphp

                @foreach($rows as $chunk)
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle mb-0" style="table-layout: fixed; width: 100%;">
                            <thead>
                            <tr>
                                <th class="text-center" style="width: 10%; background-color: #f8f9fa; font-size: 0.8rem;">TANGGAL</th>
                                @foreach($chunk as $day)
                                    @php
                                        $effectiveStatus = $day['status'];
                                        if ($effectiveStatus === '' && !empty($day['check_in'])) {
                                            if ($employee->isSecurity()) { $effectiveStatus = 'SECURITY_HADIR'; }
                                            elseif ($employee->isPramubakti()) { $effectiveStatus = 'PRAMUBAKTI_HADIR'; }
                                        }
                                        $bg = $effectiveStatus && isset($statusColors[$effectiveStatus]) ? $statusColors[$effectiveStatus] : '#ffffff';
                                    @endphp
                                    <th class="text-center" style="background-color: {{ $bg }}; color: {{ (str_contains($effectiveStatus, 'HADIR') || in_array($effectiveStatus, ['WFH', 'ALPA', 'TANPA KETERANGAN', 'TIDAK ABSEN MASUK', 'TIDAK ABSEN PULANG', 'IZIN MASUK TERLAMBAT', 'TL-1', 'TL-2', 'TERLAMBAT', 'SAKIT'])) ? '#fff' : '#212529' }}; width: 5%;">{{ $day['date'] }}</th>
                                    <th class="text-center" style="width: 5%; font-size: 0.7rem;">PARAF</th>
                                @endforeach
                                @php $emptyCells = 9 - count($chunk); @endphp
                                @for($i = 0; $i < $emptyCells; $i++)
                                    <th style="width: 5%;"></th>
                                    <th style="width: 5%;"></th>
                                @endfor
                            </tr>
                            <tr>
                                <th class="text-center" style="background-color: #f8f9fa; font-size: 0.8rem;">HARI</th>
                                @foreach($chunk as $day)
                                    <th class="text-center" style="font-size: 0.75rem;">{{ $day['day_name'] }}</th>
                                    <th></th>
                                @endforeach
                                @for($i = 0; $i < $emptyCells; $i++)
                                    <th></th>
                                    <th></th>
                                @endfor
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <th class="text-center" style="background-color: #f8f9fa; font-size: 0.75rem;">JAM DATANG</th>
                                @foreach($chunk as $day)
                                    @php
                                        $effectiveStatus = $day['status'];
                                        if ($effectiveStatus === '' && !empty($day['check_in'])) {
                                            if ($employee->isSecurity()) { $effectiveStatus = 'SECURITY_HADIR'; }
                                            elseif ($employee->isPramubakti()) { $effectiveStatus = 'PRAMUBAKTI_HADIR'; }
                                        }
                                        $bg = $effectiveStatus && isset($statusColors[$effectiveStatus]) ? $statusColors[$effectiveStatus] : '#ffffff';
                                        $showStatus = $effectiveStatus && in_array($effectiveStatus, $statusAsLabel, true);
                                        
                                        $label = $statusDisplayMap[$effectiveStatus] ?? $effectiveStatus;
                                        if (str_contains($effectiveStatus, 'HADIR')) { $label = 'HADIR'; }
                                    @endphp
                                    @if($showStatus)
                                        <td class="text-center" style="background-color: {{ $bg }}; color: {{ in_array($effectiveStatus, ['WFH', 'ALPA', 'TANPA KETERANGAN', 'TIDAK ABSEN MASUK', 'TIDAK ABSEN PULANG', 'IZIN MASUK TERLAMBAT', 'TL-1', 'TL-2', 'TERLAMBAT', 'SAKIT', 'SECURITY_HADIR', 'PRAMUBAKTI_HADIR']) ? '#fff' : '#212529' }}; font-size: 0.75rem;" rowspan="2">{{ $label }}</td>
                                    @else
                                        <td class="text-center" style="font-size: 0.8rem;">{{ $day['check_in'] }}</td>
                                    @endif
                                    <td></td>
                                @endforeach
                                @for($i = 0; $i < $emptyCells; $i++)
                                    <td></td>
                                    <td></td>
                                @endfor
                            </tr>
                            <tr>
                                <th class="text-center" style="background-color: #f8f9fa; font-size: 0.75rem;">JAM PULANG</th>
                                @foreach($chunk as $day)
                                    @php
                                        $effectiveStatus = $day['status'];
                                        if ($effectiveStatus === '' && !empty($day['check_in'])) {
                                            if ($employee->isSecurity()) { $effectiveStatus = 'SECURITY_HADIR'; }
                                            elseif ($employee->isPramubakti()) { $effectiveStatus = 'PRAMUBAKTI_HADIR'; }
                                        }
                                        $showStatus = $effectiveStatus && in_array($effectiveStatus, $statusAsLabel, true);
                                    @endphp
                                    @if(!$showStatus)
                                        <td class="text-center" style="font-size: 0.8rem;">{{ $day['check_out'] }}</td>
                                    @endif
                                    <td></td>
                                @endforeach
                                @for($i = 0; $i < $emptyCells; $i++)
                                    <td></td>
                                    <td></td>
                                @endfor
                            </tr>
                            </tbody>
                        </table>
                    </div>
                @endforeach

                <div class="mt-2">
                    <div class="d-flex flex-wrap" style="font-size: 0.8rem;">
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #FFFF00; border: 1px solid #ccc;"></span>
                            <span class="ms-1">DL (Dinas Luar)</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #008000; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Sakit</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #ADD8E6; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Izin</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #00008B; border: 1px solid #ccc;"></span>
                            <span class="ms-1">WFH</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #FFA500; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Cuti</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #FFC0CB; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Izin Pulang Cepat</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #800080; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Izin Masuk Terlambat</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #FF8C00; border: 1px solid #ccc;"></span>
                            <span class="ms-1">TL-1 / TL-2 / Terlambat (TL3)</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #000000; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Tidak Absen Masuk</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #808080; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Tidak Absen Pulang</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #FF0000; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Alpa</span>
                        </div>
                    </div>
                    <div class="mt-1" style="font-size: 0.8rem;">
                        <strong>Keterangan:</strong>
                        Terlambat {{ $summaryLateMinutes ?? 0 }} menit,
                        Lembur {{ $summaryOvertimeMinutes ?? 0 }} menit,
                        Izin {{ $summaryLeave['IZIN'] ?? 0 }} x,
                        Sakit {{ $summaryLeave['SAKIT'] ?? 0 }} x,
                        Cuti {{ $summaryLeave['CUTI'] ?? 0 }} x,
                        Alpa {{ $summaryLeave['ALPA'] ?? 0 }} x.
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script>
        (function () {
            const form = document.getElementById('attendanceFilterForm');
            const pdfBtn = document.getElementById('downloadPdfBtn');
            const excelBtn = document.getElementById('downloadExcelBtn');

            if (!form || !pdfBtn || !excelBtn) {
                return;
            }

            const triggerDetailDownload = function (baseUrl) {
                const employeeSelect = form.querySelector('select[name="employee_id"]');
                const yearInput = form.querySelector('input[name="year"]');
                const monthInput = form.querySelector('input[name="month"]');
                const lateRuleSelect = form.querySelector('select[name="late_rule"]');

                if (employeeSelect && !employeeSelect.value) {
                    alert('Silakan pilih pegawai terlebih dahulu.');
                    return;
                }

                if (!yearInput || !yearInput.value || !monthInput || !monthInput.value) {
                    alert('Silakan isi tahun dan bulan terlebih dahulu.');
                    return;
                }

                const params = new URLSearchParams();
                if (employeeSelect && employeeSelect.value) {
                    params.append('employee_id', employeeSelect.value);
                }
                params.append('year', yearInput.value);
                params.append('month', monthInput.value);
                if (lateRuleSelect && lateRuleSelect.value) {
                    params.append('late_rule', lateRuleSelect.value);
                }

                window.location.href = baseUrl + '?' + params.toString();
            };

            pdfBtn.addEventListener('click', function () {
                triggerDetailDownload("{{ route('reports.attendance.pdf') }}");
            });

            excelBtn.addEventListener('click', function () {
                triggerDetailDownload("{{ route('reports.attendance.excel') }}");
            });
        })();

        function downloadRecap(type, format) {
            let url = '';
            let params = new URLSearchParams();

            if (type === 'daily') {
                const date = document.getElementById('recap_date').value;
                url = format === 'pdf' ? "{{ route('reports.daily_recap.pdf') }}" : "{{ route('reports.daily_recap.excel') }}";
                params.append('date', date);
            } else if (type === 'wfh_daily') {
                const date = document.getElementById('recap_date').value;
                url = format === 'pdf' ? "{{ route('reports.wfh_daily.pdf') }}" : "{{ route('reports.wfh_daily.excel') }}";
                params.append('date', date);
            } else if (type === 'wfh_monthly') {
                const month = document.getElementById('recap_month').value;
                url = format === 'pdf' ? "{{ route('reports.wfh_monthly.pdf') }}" : "{{ route('reports.wfh_monthly.excel') }}";
                params.append('month', month);
            } else if (type === 'meal_allowance') {
                const month = document.getElementById('recap_month').value;
                url = "{{ route('reports.meal_allowance.pdf') }}";
                params.append('month', month);
            }

            if (url) {
                window.location.href = url + '?' + params.toString();
            }
        }

        (function () {
            const selfPdf = document.getElementById('selfRecapPdfBtn');
            const selfExcel = document.getElementById('selfRecapExcelBtn');
            if (selfPdf && selfExcel) {
                selfPdf.addEventListener('click', function () {
                    const date = document.getElementById('self_recap_date')?.value;
                    const params = new URLSearchParams();
                    if (date) params.append('date', date);
                    window.location.href = "{{ route('reports.daily_recap.pdf') }}" + '?' + params.toString();
                });
                selfExcel.addEventListener('click', function () {
                    const date = document.getElementById('self_recap_date')?.value;
                    const params = new URLSearchParams();
                    if (date) params.append('date', date);
                    window.location.href = "{{ route('reports.daily_recap.excel') }}" + '?' + params.toString();
                });
            }

            const btn = document.getElementById('btnEditingPdf');
            if (!btn) {
                return;
            }

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const params = new URLSearchParams();

                const employeeId = document.getElementById('edit_employee_id')?.value;
                const startDate = document.getElementById('edit_start_date')?.value;
                const endDate = document.getElementById('edit_end_date')?.value;

                if (employeeId) {
                    params.append('employee_id', employeeId);
                }

                if (startDate) params.append('start_date', startDate);
                if (endDate) params.append('end_date', endDate);

                window.location.href = "{{ route('reports.attendance_editing.pdf') }}" + '?' + params.toString();
            });
        })();

        (function () {
            const btn = document.getElementById('btnIssuesPdf');
            if (!btn) {
                return;
            }

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const params = new URLSearchParams();

                const employeeId = document.getElementById('issue_employee_id')?.value;
                const startDate = document.getElementById('issue_start_date')?.value;
                const endDate = document.getElementById('issue_end_date')?.value;

                if (employeeId) {
                    params.append('employee_id', employeeId);
                }

                if (startDate) params.append('start_date', startDate);
                if (endDate) params.append('end_date', endDate);

                window.location.href = "{{ route('reports.attendance_issues.pdf') }}" + '?' + params.toString();
            });
        })();
    </script>
@endsection
