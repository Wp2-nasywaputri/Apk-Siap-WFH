@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Absen Manual (IOS/Verifikasi)</h1>
        <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="post" action="{{ route('attendances.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Pegawai</label>
                        <select name="employee_id" class="form-select select2" required>
                            <option value="">Pilih Pegawai</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                    {{ $employee->name }} ({{ $employee->nip ?? $employee->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Jam Masuk</label>
                        <input type="time" name="check_in_time" class="form-control" value="{{ old('check_in_time', '07:30') }}">
                        @error('check_in_time')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Jam Pulang</label>
                        <input type="time" name="check_out_time" class="form-control" value="{{ old('check_out_time', '16:00') }}">
                        @error('check_out_time')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Status Kehadiran</label>
                        <select name="status" class="form-select" required>
                            <option value="present" @selected(old('status') == 'present')>Hadir Tepat Waktu</option>
                            <option value="late" @selected(old('status') == 'late')>Terlambat</option>
                            <option value="absent" @selected(old('status') == 'absent')>Alpa (Tanpa Keterangan)</option>
                        </select>
                        @error('status')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Alasan Koreksi / Keterangan</label>
                        <input type="text" name="correction_reason" class="form-control" list="correctionReasons" 
                               value="{{ old('correction_reason', 'Absen Manual Pengguna IOS') }}" required>
                        <datalist id="correctionReasons">
                            <option value="Absen Manual Pengguna IOS">
                            <option value="Terverifikasi via CCTV">
                            <option value="Lupa Absen Masuk">
                            <option value="Lupa Absen Pulang">
                        </datalist>
                        @error('correction_reason')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Catatan Admin (Internal)</label>
                        <textarea name="admin_notes" class="form-control" rows="2">{{ old('admin_notes') }}</textarea>
                        @error('admin_notes')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Foto Selfie Masuk</label>
                        <input type="file" name="selfie_in" class="form-control" accept="image/*">
                        @error('selfie_in')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Foto Selfie Pulang</label>
                        <input type="file" name="selfie_out" class="form-control" accept="image/*">
                        @error('selfie_out')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-4">Simpan Absensi Manual</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
