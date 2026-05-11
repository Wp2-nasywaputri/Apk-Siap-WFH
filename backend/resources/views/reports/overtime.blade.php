@extends('layouts.app')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
    @endphp
    <h1 class="h4 mb-3">Laporan Lembur Pegawai</h1>

    <form method="get" class="row g-2 mb-3">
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
        @if($employee)
            <div class="col-md-3 align-self-end text-end">
                <a href="{{ route('reports.overtime.pdf', ['employee_id' => $employeeId, 'year' => $year, 'month' => $month]) }}"
                   class="btn btn-outline-primary">Unduh PDF</a>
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

                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Durasi (menit)</th>
                            <th>Durasi (jam)</th>
                            <th>Uang Lembur</th>
                            <th>Uang Makan</th>
                            <th>Total</th>
                            <th>No. Surat Tugas</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($rows as $row)
                            <tr>
                                <td>{{ $row['date'] }}</td>
                                <td>{{ $row['day_name'] }}</td>
                                <td>{{ $row['start'] }}</td>
                                <td>{{ $row['end'] }}</td>
                                <td class="text-end">{{ $row['minutes'] }}</td>
                                <td class="text-end">{{ $row['hours'] }}</td>
                                <td class="text-end">{{ number_format((float) ($row['overtime_pay'] ?? 0), 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format((float) ($row['meal_pay'] ?? 0), 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format((float) ($row['total_pay'] ?? 0), 0, ',', '.') }}</td>
                                <td>{{ $row['letter_number'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">Tidak ada data lembur untuk periode ini.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    <strong>Total Lembur</strong> :
                    {{ $totalMinutes }} menit ({{ round($totalMinutes / 60, 2) }} jam)
                </div>
                <div class="mt-1">
                    <strong>Total Dibayarkan</strong> :
                    Rp {{ number_format((float) ($totalPay ?? 0), 0, ',', '.') }}
                </div>
            </div>
        </div>
    @endif
@endsection
