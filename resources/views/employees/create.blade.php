@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Tambah Pegawai</h1>

    <form method="post" action="{{ route('employees.store') }}" class="row g-3">
        @csrf

        <div class="col-md-6">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">NIP</label>
            <input type="text" name="nip" value="{{ old('nip') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">NIK</label>
            <input type="text" name="nik" value="{{ old('nik') }}" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Jenis Pegawai</label>
            <select name="employee_type_id" class="form-select" required>
                <option value="">Pilih Jenis</option>
                @foreach($types as $type)
                    <option value="{{ $type->id }}" @if(old('employee_type_id') == $type->id) selected @endif>{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Jabatan</label>
            <input type="text" name="position" value="{{ old('position') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Unit Kerja</label>
            <input type="text" name="work_unit" value="{{ old('work_unit') }}" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">No. HP</label>
            <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="active" @if(old('status', 'active') === 'active') selected @endif>Aktif</option>
                <option value="inactive" @if(old('status') === 'inactive') selected @endif>Nonaktif</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="join_date" value="{{ old('join_date') }}" class="form-control">
        </div>
        <div class="col-md-8">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection

