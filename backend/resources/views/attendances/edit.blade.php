@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Edit Absensi</h1>

    <form method="post" action="{{ route('attendances.update', $attendance) }}" class="card">
        @csrf
        @method('put')

        <div class="card-body row g-3">
            <div class="col-md-4">
                <label class="form-label">Pegawai</label>
                <input type="text" class="form-control" value="{{ optional($attendance->employee)->name }}" disabled>
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control"
                       value="{{ old('date', optional($attendance->date)->toDateString()) }}">
                @error('date')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-2">
                <label class="form-label">Jam Masuk</label>
                <input type="time" name="check_in_time" class="form-control"
                       value="{{ old('check_in_time', optional($attendance->check_in)->format('H:i')) }}">
                @error('check_in_time')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-2">
                <label class="form-label">Jam Pulang</label>
                <input type="time" name="check_out_time" class="form-control"
                       value="{{ old('check_out_time', optional($attendance->check_out)->format('H:i')) }}">
                @error('check_out_time')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @php
                        $currentStatus = old('status', $attendance->status);
                    @endphp
                    <option value="present" @if($currentStatus === 'present') selected @endif>Hadir</option>
                    <option value="late" @if($currentStatus === 'late') selected @endif>Terlambat</option>
                    <option value="absent" @if($currentStatus === 'absent') selected @endif>Alpa</option>
                </select>
                @error('status')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-9">
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $attendance->notes) }}</textarea>
                @error('notes')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('attendances.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
@endsection

