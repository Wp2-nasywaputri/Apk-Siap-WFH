@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Shift Kerja</h1>
        <a href="{{ route('shifts.create') }}" class="btn btn-primary btn-sm">Tambah Shift</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                <tr>
                    <th>Nama Shift</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Toleransi Telat (menit)</th>
                    <th>Mulai Lembur</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($shifts as $shift)
                    <tr>
                        <td>{{ $shift->shift_name }}</td>
                        <td>{{ \Illuminate\Support\Str::of($shift->check_in_time)->substr(0, 5) }}</td>
                        <td>{{ \Illuminate\Support\Str::of($shift->check_out_time)->substr(0, 5) }}</td>
                        <td>{{ $shift->late_tolerance_minutes }}</td>
                        <td>{{ $shift->overtime_start_time ? \Illuminate\Support\Str::of($shift->overtime_start_time)->substr(0, 5) : '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('shifts.edit', $shift) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('shifts.destroy', $shift) }}" method="post" class="d-inline"
                                  onsubmit="return confirm('Hapus shift ini?');">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center p-4">Belum ada shift kerja.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $shifts->links() }}
        </div>
    </div>
@endsection

