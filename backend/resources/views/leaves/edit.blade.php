@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Edit Izin / Koreksi</h1>

    <form method="post" action="{{ route('leaves.update', $leave) }}" class="card" enctype="multipart/form-data">
        @csrf
        @method('put')

        <input type="hidden" name="redirect" value="{{ old('redirect', request('redirect')) }}">

        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label">Pegawai</label>
                @if($isAdmin)
                    <select name="employee_id" class="form-select">
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" @if((int) old('employee_id', $leave->employee_id) === (int) $employee->id) selected @endif>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('employee_id')
                    <div class="text-danger small">{{ $message }}</div>
                    @enderror
                @else
                    <input type="text" class="form-control" value="{{ optional($leave->employee)->name }}" disabled>
                @endif
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ old('date', optional($leave->date)->toDateString()) }}" required>
                @error('date')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Jenis</label>
                @php
                    $currentTypeId = (string) old('leave_type_id', (string) $leave->leave_type_id);
                @endphp
                <select name="leave_type_id" class="form-select" required>
                    @foreach($types as $type)
                        @if(!in_array($type->name, $excludedTypes))
                            <option value="{{ $type->id }}" @if($currentTypeId === (string) $type->id) selected @endif>
                                {{ $leaveLabelMap[$type->name] ?? $type->name }}
                            </option>
                        @endif
                    @endforeach
                    <option value="TBL" @if($currentTypeId === 'TBL') selected @endif>TBL (Tugas Belajar)</option>
                </select>
                @error('leave_type_id')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Keterangan (opsional)</label>
                <input type="text" name="description" class="form-control" maxlength="255" value="{{ old('description', $leave->description) }}">
                @error('description')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Bukti</label>
                @if($leave->proof_path)
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <a href="{{ route('leaves.proof', $leave) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            Lihat Bukti
                        </a>
                        <span class="text-muted small">
                            {{ $leave->proof_original_name ?: basename($leave->proof_path) }}
                        </span>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="remove_proof" name="remove_proof" value="1">
                        <label class="form-check-label" for="remove_proof">Hapus bukti yang ada</label>
                    </div>
                @else
                    <div class="text-muted small">Tidak ada bukti</div>
                @endif

                <div class="mt-2">
                    <input type="file" name="proof_file" class="form-control" accept="image/*,application/pdf">
                    <div class="form-text">Mendukung JPG/PNG/WEBP/PDF (maks. 10 MB).</div>
                    @error('proof_file')
                    <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="{{ request('redirect') ?: route('leaves.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
@endsection
