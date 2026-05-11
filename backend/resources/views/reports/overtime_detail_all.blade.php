@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Laporan Lembur Semua Pegawai (Detail)</h1>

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
            <a href="{{ route('reports.overtime.recap', ['year' => $year, 'month' => $month]) }}"
               class="btn btn-outline-secondary">Lihat Rekap</a>
            <a href="{{ route('reports.overtime.detail_all_pdf', ['year' => $year, 'month' => $month]) }}"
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
                        <th style="width: 5%;">No</th>
                        <th style="width: 25%;">Pegawai</th>
                        <th style="width: 10%;">Tanggal</th>
                        <th style="width: 12%;">Hari</th>
                        <th style="width: 8%;">Mulai</th>
                        <th style="width: 8%;">Selesai</th>
                        <th style="width: 10%;">Durasi (menit)</th>
                        <th style="width: 10%;">Durasi (jam)</th>
                        <th style="width: 10%;">Uang Lembur</th>
                        <th style="width: 10%;">Uang Makan</th>
                        <th style="width: 10%;">Total</th>
                        <th style="width: 12%;">No. Surat Tugas</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php $no = 1; @endphp
                    @forelse($rows as $row)
                        @if(($row['letter_number'] ?? '') === 'TOTAL' && ($row['date'] ?? '') === '')
                            <tr class="table-secondary">
                                <td colspan="6" class="text-end"><strong>Total {{ $row['employee_name'] }}</strong></td>
                                <td class="text-end"><strong>{{ $row['minutes'] }}</strong></td>
                                <td class="text-end"><strong>{{ $row['hours'] }}</strong></td>
                                <td class="text-end"><strong>-</strong></td>
                                <td class="text-end"><strong>-</strong></td>
                                <td class="text-end"><strong>{{ number_format((float) ($row['total_pay'] ?? 0), 0, ',', '.') }}</strong></td>
                                <td></td>
                            </tr>
                        @else
                            <tr>
                                <td class="text-end">{{ $no++ }}</td>
                                <td>{{ $row['employee_name'] }}</td>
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
                        @endif
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">Tidak ada data lembur untuk periode ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">
                <strong>Total Lembur Semua Pegawai</strong> :
                {{ $totalMinutes }} menit ({{ round($totalMinutes / 60, 2) }} jam)
            </div>
            <div class="mt-1">
                <strong>Total Dibayarkan Semua Pegawai</strong> :
                Rp {{ number_format((float) ($totalPay ?? 0), 0, ',', '.') }}
            </div>
        </div>
    </div>
@endsection
