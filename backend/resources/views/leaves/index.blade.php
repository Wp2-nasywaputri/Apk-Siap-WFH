@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Izin, Sakit, dan Koreksi Absensi</h1>

    <div class="row">
        <div class="col-md-5">
            <div class="card mb-3">
                <div class="card-body">
                    <h2 class="h6 mb-3">Entry Baru</h2>
                    @php
                        $leaveLabelMap = [
                            'Masuk Terlambat > 2 Jam' => 'Izin Masuk Terlambat > 2 Jam',
                            'Pulang Cepat' => 'Izin Pulang Cepat',
                        ];
                        $excludedTypes = ['Lupa Absen Masuk', 'Lupa Absen Pulang'];
                    @endphp

                    <form method="post" action="{{ route('leaves.store') }}" class="row g-2" enctype="multipart/form-data">
                        @csrf
                        <div class="col-12">
                            <label class="form-label">Pegawai</label>
                            <select name="employee_id" class="form-select" required>
                                <option value="">Pilih Pegawai</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" @if(request('employee_id') == $employee->id) selected @endif>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6" id="leave-date-single">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="date" value="{{ request('date') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 d-none" id="leave-date-start">
                            <label class="form-label">Tanggal Awal</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
                        </div>
                        <div class="col-md-6 d-none" id="leave-date-end">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis</label>
                            <select name="leave_type_id" class="form-select" required id="leave-type-select">
                                <option value="">Pilih Jenis</option>
                                @foreach($types as $type)
                                    @if(!in_array($type->name, $excludedTypes))
                                        <option value="{{ $type->id }}" data-name="{{ strtoupper($type->name) }}">
                                            {{ $leaveLabelMap[$type->name] ?? $type->name }}
                                        </option>
                                    @endif
                                @endforeach
                                <option value="TBL" data-name="TBL">TBL (Tugas Belajar)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan (opsional)</label>
                            <input type="text" name="description" class="form-control" maxlength="255">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Bukti (opsional)</label>
                            <input type="file" name="proof_file" class="form-control" accept="image/*,application/pdf">
                            <div class="form-text">Mendukung JPG/PNG/WEBP/PDF (maks. 10 MB).</div>
                        </div>
                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                    <script>
                        (function () {
                            var typeSelect = document.getElementById('leave-type-select');
                            var singleWrap = document.getElementById('leave-date-single');
                            var startWrap = document.getElementById('leave-date-start');
                            var endWrap = document.getElementById('leave-date-end');
                            if (!typeSelect || !singleWrap || !startWrap || !endWrap) return;

                            var singleInput = singleWrap.querySelector('input[name="date"]');
                            var startInput = startWrap.querySelector('input[name="start_date"]');
                            var endInput = endWrap.querySelector('input[name="end_date"]');

                            function syncMode() {
                                var opt = typeSelect.options[typeSelect.selectedIndex];
                                var name = (opt && opt.getAttribute('data-name')) ? opt.getAttribute('data-name') : (opt ? (opt.text || '') : '');
                                name = String(name || '').toUpperCase();
                                var isCuti = name.indexOf('CUTI') !== -1;

                                if (isCuti) {
                                    singleWrap.classList.add('d-none');
                                    startWrap.classList.remove('d-none');
                                    endWrap.classList.remove('d-none');
                                    if (singleInput) singleInput.required = false;
                                    if (startInput) startInput.required = true;
                                    if (endInput) endInput.required = true;
                                } else {
                                    singleWrap.classList.remove('d-none');
                                    startWrap.classList.add('d-none');
                                    endWrap.classList.add('d-none');
                                    if (singleInput) singleInput.required = true;
                                    if (startInput) startInput.required = false;
                                    if (endInput) endInput.required = false;
                                }
                            }

                            typeSelect.addEventListener('change', syncMode);
                            syncMode();
                        })();
                    </script>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h2 class="h6 mb-3">Riwayat Izin / Koreksi</h2>

                    <form method="get" class="row g-2 mb-3">
                        <div class="col-md-5">
                            <select name="employee_id" class="form-select">
                                <option value="">Semua Pegawai</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" @if(request('employee_id') == $employee->id) selected @endif>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="leave_type_id" class="form-select">
                                <option value="">Semua Jenis</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}" @if(request('leave_type_id') == $type->id) selected @endif>
                                        {{ $leaveLabelMap[$type->name] ?? $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="month" name="month" value="{{ request('month') }}" class="form-control" placeholder="Bulan">
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control" placeholder="Dari">
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control" placeholder="Sampai">
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-outline-secondary w-100">Go</button>
                        </div>
                        <div class="col-md-12 text-end">
                            <a href="{{ route('leaves.report.pdf', request()->query()) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                Export PDF
                            </a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pegawai</th>
                                <th>Jenis</th>
                                <th>Keterangan</th>
                                <th class="text-center" style="width: 110px;">Bukti</th>
                                <th class="text-center" style="width: 80px;">Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($leaves as $leave)
                                <tr>
                                    <td>{{ $leave->date->format('Y-m-d') }}</td>
                                    <td>{{ optional($leave->employee)->name }}</td>
                                    <td>
                                        {{ $leaveLabelMap[optional($leave->type)->name] ?? optional($leave->type)->name }}
                                    </td>
                                    <td>{{ $leave->description }}</td>
                                    <td class="text-center">
                                        @if($leave->proof_path)
                                            <a href="{{ route('leaves.proof', $leave) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat</a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            <a href="{{ route('leaves.edit', $leave) }}?redirect={{ urlencode(request()->fullUrl()) }}" class="btn btn-sm btn-outline-secondary">
                                                Edit
                                            </a>
                                            <form action="{{ route('leaves.destroy', $leave) }}" method="post" onsubmit="return confirm('Hapus data ini?');">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-2">
                        {{ $leaves->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
