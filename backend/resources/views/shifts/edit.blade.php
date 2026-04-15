@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Edit Shift Kerja</h1>

    <form method="post" action="{{ route('shifts.update', $shift) }}" class="row g-3">
        @csrf
        @method('put')

        <div class="col-md-4">
            <label class="form-label">Nama Shift</label>
            <input type="text" name="shift_name" value="{{ old('shift_name', $shift->shift_name) }}" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Jam Masuk</label>
            <input type="time" name="check_in_time" value="{{ old('check_in_time', \Illuminate\Support\Str::of($shift->check_in_time)->substr(0, 5)) }}" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Jam Pulang</label>
            <input type="time" name="check_out_time" value="{{ old('check_out_time', \Illuminate\Support\Str::of($shift->check_out_time)->substr(0, 5)) }}" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Toleransi Telat (menit)</label>
            <input type="number" name="late_tolerance_minutes" value="{{ old('late_tolerance_minutes', $shift->late_tolerance_minutes) }}" class="form-control" min="0">
        </div>
        <div class="col-md-2">
            <label class="form-label">Mulai Lembur</label>
            <input type="time" name="overtime_start_time" value="{{ old('overtime_start_time', $shift->overtime_start_time ? \Illuminate\Support\Str::of($shift->overtime_start_time)->substr(0, 5) : '') }}" class="form-control">
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('shifts.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection

