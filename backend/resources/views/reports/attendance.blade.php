@extends('layouts.app')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
    @endphp
    <h1 class="h4 mb-3">Daftar Hadir Pegawai</h1>

    <form method="get" class="row g-2 mb-3" id="attendanceFilterForm">
        <div class="col-md-3">
            <label class="form-label">Pegawai</label>
            @if($isAdmin)
                <select name="employee_id" class="form-select" required>
                    <option value="">Pilih Pegawai</option>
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
            <input type="number" name="year" value="{{ $year }}" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Bulan</label>
            <input type="number" name="month" value="{{ $month }}" class="form-control" min="1" max="12" required>
        </div>
        <div class="col-md-2 align-self-end">
            <button type="submit" class="btn btn-outline-secondary w-100">Tampilkan</button>
        </div>
        <div class="col-md-3 align-self-end text-end">
            <button type="button" id="downloadPdfBtn" class="btn btn-outline-primary">Unduh PDF</button>
        </div>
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
                        'DL' => '#ffff00',
                        'SAKIT' => '#00ff00',
                        'IZIN' => '#00ffff',
                        'CUTI' => '#ffa500',
                        'TANPA KETERANGAN' => '#ff9999',
                        'ALPA' => '#ff9999',
                        'LUPA ABSEN MASUK' => '#ffccff',
                        'LUPA ABSEN PULANG' => '#ffccff',
                        'MASUK TERLAMBAT > 2 JAM' => '#ffd700',
                        'PULANG CEPAT' => '#ffb347',
                        'WFH' => '#cce0ff',
                        'LIBUR' => '#e0e0e0',
                        'LIBUR WEEKEND' => '#f2f2f2',
                    ];

                    $statusDisplayMap = [
                        'MASUK TERLAMBAT > 2 JAM' => 'IZIN MASUK TERLAMBAT',
                        'PULANG CEPAT' => 'IZIN PULANG CEPAT',
                    ];

                    $statusAsLabel = ['DL','SAKIT','IZIN','CUTI','TANPA KETERANGAN','ALPA','LUPA ABSEN MASUK','LUPA ABSEN PULANG','MASUK TERLAMBAT > 2 JAM','PULANG CEPAT','WFH'];
                @endphp

                @foreach($rows as $chunk)
                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                            <tr>
                                @foreach($chunk as $day)
                                    @php
                                        $bg = $day['status'] && isset($statusColors[$day['status']]) ? $statusColors[$day['status']] : '#ffffff';
                                    @endphp
                                    <th class="text-center" style="background-color: {{ $bg }};">TGL {{ $day['date'] }}</th>
                                    <th class="text-center">
                                        @if(!empty($day['needs_paraf']))
                                            PARAF
                                        @endif
                                    </th>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($chunk as $day)
                                    <th class="text-center">{{ $day['day_name'] }}</th>
                                    <th></th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                @foreach($chunk as $day)
                                    @php
                                        $bg = $day['status'] && isset($statusColors[$day['status']]) ? $statusColors[$day['status']] : '#ffffff';
                                        $showStatus = $day['status'] && in_array($day['status'], $statusAsLabel, true);
                                        $label = $statusDisplayMap[$day['status']] ?? $day['status'];
                                    @endphp
                                    @if($showStatus)
                                        <td class="text-center" style="background-color: {{ $bg }};">{{ $label }}</td>
                                    @else
                                        <td class="text-center">{{ $day['check_in'] }}</td>
                                    @endif
                                    <td></td>
                                @endforeach
                            </tr>
                            <tr>
                                @foreach($chunk as $day)
                                    @php
                                        $showStatus = $day['status'] && in_array($day['status'], $statusAsLabel, true);
                                    @endphp
                                    @if($showStatus)
                                        <td class="text-center"></td>
                                    @else
                                        <td class="text-center">{{ $day['check_out'] }}</td>
                                    @endif
                                    <td></td>
                                @endforeach
                            </tr>
                            </tbody>
                        </table>
                    </div>
                @endforeach

                <div class="mt-2">
                    <div class="d-flex flex-wrap" style="font-size: 0.8rem;">
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #ffff00; border: 1px solid #ccc;"></span>
                            <span class="ms-1">DL (Dinas Luar)</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #00ff00; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Sakit</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #00ffff; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Izin</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #ffa500; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Cuti</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #ff9999; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Tanpa Keterangan / Alpa</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #ffccff; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Lupa Absen Masuk / Pulang</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #ffd700; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Masuk Terlambat &gt; 2 Jam</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #ffb347; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Pulang Cepat</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #cce0ff; border: 1px solid #ccc;"></span>
                            <span class="ms-1">WFH</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #e0e0e0; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Libur (Hari Libur)</span>
                        </div>
                        <div class="me-3 mb-1">
                            <span class="d-inline-block rounded" style="width: 18px; height: 10px; background-color: #f2f2f2; border: 1px solid #ccc;"></span>
                            <span class="ms-1">Libur (Sabtu/Minggu)</span>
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
            const btn = document.getElementById('downloadPdfBtn');

            if (!form || !btn) {
                return;
            }

            btn.addEventListener('click', function () {
                const employeeSelect = form.querySelector('select[name="employee_id"]');
                const yearInput = form.querySelector('input[name="year"]');
                const monthInput = form.querySelector('input[name="month"]');

                if (!employeeSelect || !employeeSelect.value) {
                    alert('Silakan pilih pegawai terlebih dahulu.');
                    return;
                }

                if (!yearInput || !yearInput.value || !monthInput || !monthInput.value) {
                    alert('Silakan isi tahun dan bulan terlebih dahulu.');
                    return;
                }

                const baseUrl = "{{ route('reports.attendance.pdf') }}";
                const params = new URLSearchParams({
                    employee_id: employeeSelect.value,
                    year: yearInput.value,
                    month: monthInput.value,
                });

                window.location.href = baseUrl + '?' + params.toString();
            });
        })();
    </script>
@endsection
