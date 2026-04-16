@extends('layouts.app')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    <h1 class="h4 mb-3">Rekap Absensi</h1>

    <form method="get" class="row g-2 mb-3">
        <div class="col-md-3">
            <select name="employee_id" class="form-select">
                <option value="">Semua Pegawai</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" @if(request('employee_id') == $employee->id) selected @endif>{{ $employee->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="from" value="{{ request('from') }}" class="form-control" placeholder="Dari">
        </div>
        <div class="col-md-2">
            <input type="date" name="to" value="{{ request('to') }}" class="form-control" placeholder="Sampai">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-secondary w-100">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pegawai</th>
                <th>Metode</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
            </thead>
            <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->date }}</td>
                    <td>{{ optional($attendance->employee)->name }}</td>
                    <td>{{ $attendance->method }}</td>
                    <td>{{ optional($attendance->check_in)->format('H:i') }}</td>
                    <td>{{ optional($attendance->check_out)->format('H:i') }}</td>
                    <td>
                        @if($attendance->status === 'late')
                            <span class="badge bg-warning text-dark">Terlambat</span>
                        @elseif($attendance->status === 'absent')
                            <span class="badge bg-danger">Alpa</span>
                        @elseif($attendance->status === 'present')
                            <span class="badge bg-success">Hadir</span>
                        @endif
                    </td>
                    <td>
                        @php $notes = $attendance->notes; @endphp
                        @if($notes)
                            @php
                                $ext = strtolower(pathinfo($notes, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                            @endphp
                            @if($isImage)
                                <a href="{{ asset('storage/' . $notes) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $notes) }}" alt="Foto absensi"
                                         style="max-width: 80px; max-height: 80px; object-fit: cover;">
                                </a>
                            @else
                                <a href="{{ asset('storage/' . $notes) }}" target="_blank">
                                    {{ basename($notes) }}
                                </a>
                            @endif
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data absensi.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $attendances->links() }}
@endsection
