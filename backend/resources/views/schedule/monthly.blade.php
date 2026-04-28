@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Jadwal Kerja Bulanan</h1>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="get" action="{{ route('schedule.monthly.index') }}" class="row g-2 mb-3">
        <div class="col-md-2">
            <label class="form-label">Tahun</label>
            <input type="number" name="year" value="{{ $year }}" class="form-control" min="2000" max="2100" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Bulan</label>
            <input type="number" name="month" value="{{ $month }}" class="form-control" min="1" max="12" required>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-outline-secondary w-100">Muat</button>
        </div>
    </form>

    <form id="scheduleForm" method="post" action="{{ route('schedule.monthly.store') }}">
        @csrf
        <input type="hidden" name="year" value="{{ $year }}">
        <input type="hidden" name="month" value="{{ $month }}">
        <input type="hidden" name="payload" id="schedulePayload">

        <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge" style="background:#2e7d32;">WFO</span>
            <span class="badge" style="background:#fdd835;color:#000;">WFH</span>
            <span class="badge" style="background:#d32f2f;">LIBUR</span>
            <span class="badge" style="background:#1565c0;">TBL</span>
            <span class="text-muted" style="font-size: 0.9rem;">
                Default: Sabtu/Minggu LIBUR, Jumat WFH, tanggal hari libur dari menu Hari Libur = LIBUR. TBL = Tugas Belajar.
            </span>
        </div>

        <div class="table-responsive" style="max-height: 70vh;">
            <table class="table table-bordered table-sm align-middle">
                <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                <tr>
                    <th style="min-width: 220px;">Nama</th>
                    @foreach($days as $d)
                        @php
                            $bg = $d['isHoliday'] ? '#ffe0e0' : ($d['isWeekend'] ? '#f1f1f1' : '#ffffff');
                            $title = $d['holidayLabel'] ? ($d['date'] . ' - ' . $d['holidayLabel']) : $d['date'];
                        @endphp
                        <th class="text-center" style="min-width: 44px; background: {{ $bg }};" title="{{ $title }}">
                            {{ $d['day'] }}
                        </th>
                    @endforeach
                </tr>
                </thead>
                <tbody>
                @foreach($employees as $employee)
                    <tr>
                        <td style="position: sticky; left: 0; background: #fff; z-index: 1;">
                            {{ $employee->name }}
                        </td>
                        @foreach($days as $d)
                            @php
                                $dateKey = $d['date'];
                                $value = $matrixType[$employee->id][$dateKey] ?? 'WFO';
                                $shiftId = $matrixShiftId[$employee->id][$dateKey] ?? null;
                            @endphp
                            <td class="p-1">
                                <select
                                    class="form-select form-select-sm schedule-type"
                                    data-date="{{ $dateKey }}"
                                    data-employee="{{ $employee->id }}"
                                    style="font-size: 11px; padding: 2px 4px; margin-bottom: 4px;">
                                    <option value="WFO" @selected($value === 'WFO')>WFO</option>
                                    <option value="WFH" @selected($value === 'WFH')>WFH</option>
                                    <option value="LIBUR" @selected($value === 'LIBUR')>LIBUR</option>
                                    <option value="TBL" @selected($value === 'TBL')>TBL</option>
                                </select>

                                <select
                                    class="form-select form-select-sm schedule-shift"
                                    data-date="{{ $dateKey }}"
                                    data-employee="{{ $employee->id }}"
                                    style="font-size: 11px; padding: 2px 4px;">
                                    @foreach($shifts as $shift)
                                        <option value="{{ $shift->id }}" @selected((int) $shiftId === (int) $shift->id)>
                                            {{ $shift->shift_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
            <a href="{{ route('schedule.monthly.pdf', ['year' => $year, 'month' => $month]) }}" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
            </a>
            <a href="{{ route('schedule.monthly.excel', ['year' => $year, 'month' => $month]) }}" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
        </div>
    </form>

    <script>
        function applyTypeColor(selectEl) {
            const v = selectEl.value;
            if (v === 'WFO') {
                selectEl.style.backgroundColor = '#2e7d32';
                selectEl.style.color = '#fff';
            } else if (v === 'WFH') {
                selectEl.style.backgroundColor = '#fdd835';
                selectEl.style.color = '#000';
            } else if (v === 'TBL') {
                selectEl.style.backgroundColor = '#1565c0';
                selectEl.style.color = '#fff';
            } else {
                selectEl.style.backgroundColor = '#d32f2f';
                selectEl.style.color = '#fff';
            }
        }

        function syncShiftVisibility(employeeId, dateKey) {
            const typeEl = document.querySelector(`.schedule-type[data-employee="${employeeId}"][data-date="${dateKey}"]`);
            const shiftEl = document.querySelector(`.schedule-shift[data-employee="${employeeId}"][data-date="${dateKey}"]`);
            if (!typeEl || !shiftEl) return;
            if (typeEl.value === 'LIBUR' || typeEl.value === 'TBL') {
                shiftEl.style.display = 'none';
            } else {
                shiftEl.style.display = '';
            }
        }

        document.querySelectorAll('.schedule-type').forEach((el) => {
            applyTypeColor(el);
            syncShiftVisibility(el.dataset.employee, el.dataset.date);
            el.addEventListener('change', () => {
                applyTypeColor(el);
                syncShiftVisibility(el.dataset.employee, el.dataset.date);
            });
        });

        document.getElementById('scheduleForm').addEventListener('submit', function(e) {
            const payload = {};
            document.querySelectorAll('.schedule-type').forEach(el => {
                const empId = el.dataset.employee;
                const date = el.dataset.date;
                const type = el.value;
                const shiftEl = document.querySelector(`.schedule-shift[data-employee="${empId}"][data-date="${date}"]`);
                const shift = shiftEl ? shiftEl.value : null;

                if (!payload[empId]) payload[empId] = {};
                payload[empId][date] = { t: type, s: shift };
            });
            document.getElementById('schedulePayload').value = JSON.stringify(payload);
        });
    </script>
@endsection
