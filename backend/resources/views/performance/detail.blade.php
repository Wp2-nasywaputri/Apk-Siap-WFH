@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Detail Kehadiran: {{ $employee->name }} ({{ $month }}/{{ $year }})</h1>

    <a href="{{ route('performance.index', ['year' => $year, 'month' => $month, 'employee_id' => $employee->id]) }}"
       class="btn btn-outline-secondary mb-3">Kembali ke Rekap</a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jam Masuk Shift</th>
                <th>Jam Pulang Shift</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Telat (menit)</th>
                <th>Durasi Kerja (menit)</th>
                <th>Pulang Cepat?</th>
                <th>Missing Absen?</th>
                <th>Alpa?</th>
            </tr>
            </thead>
            <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $row['date'] }}</td>
                    <td>{{ $row['shift_in']->format('H:i') }}</td>
                    <td>{{ $row['shift_out']->format('H:i') }}</td>
                    <td>{{ $row['check_in'] ? $row['check_in']->format('H:i') : '-' }}</td>
                    <td>{{ $row['check_out'] ? $row['check_out']->format('H:i') : '-' }}</td>
                    <td class="text-end">{{ $row['late_minutes'] ?? '-' }}</td>
                    <td class="text-end">{{ $row['worked_minutes'] ?? '-' }}</td>
                    <td class="text-center">
                        @if($row['early_leave'])
                            Ya
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @if($row['missing_attendance'])
                            Ya
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @if($row['alpa'])
                            Ya
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada jadwal kerja untuk periode ini.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection

