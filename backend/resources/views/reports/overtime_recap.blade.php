@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Rekap Lembur Semua Pegawai</h1>

    <form method="get" class="row g-2 mb-3">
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
        <div class="col-md-6 align-self-end text-end">
            <a href="{{ route('reports.overtime.detail_all', ['year' => $year, 'month' => $month]) }}"
               class="btn btn-outline-secondary">Lihat Detail</a>
            <a href="{{ route('reports.overtime.recap_pdf', ['year' => $year, 'month' => $month]) }}"
               class="btn btn-outline-primary">Unduh PDF</a>
        </div>
    </form>

    <div class="card">
        <div class="card-body">
            <div class="mb-2">
                <strong>Periode</strong> : {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                    <tr>
                        <th>No</th>
                        <th>Pegawai</th>
                        <th>Total Lembur (menit)</th>
                        <th>Total Lembur (jam)</th>
                        <th>Total Dibayarkan</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($rows as $index => $row)
                        <tr>
                            <td class="text-end">{{ $index + 1 }}</td>
                            <td>{{ $row['employee_name'] }}</td>
                            <td class="text-end">{{ $row['total_minutes'] }}</td>
                            <td class="text-end">{{ $row['total_hours'] }}</td>
                            <td class="text-end">{{ number_format((float) ($row['total_pay'] ?? 0), 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data lembur untuk periode ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
