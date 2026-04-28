@extends('layouts.app')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
    @endphp

    <h1 class="h4 mb-3">Tambah Pegawai</h1>

    <form method="post" action="{{ route('employees.store') }}" class="row g-3" enctype="multipart/form-data">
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
            <label class="form-label">Golongan</label>
            <input type="text" name="golongan" value="{{ old('golongan') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Unit Kerja</label>
            <input type="text" name="work_unit" value="{{ old('work_unit') }}" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" name="place_of_birth" value="{{ old('place_of_birth') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Jenis Kelamin</label>
            <select name="gender" class="form-select">
                <option value="">Pilih</option>
                <option value="L" @if(old('gender') === 'L') selected @endif>Laki-laki</option>
                <option value="P" @if(old('gender') === 'P') selected @endif>Perempuan</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Agama</label>
            <input type="text" name="religion" value="{{ old('religion') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Status Perkawinan</label>
            <input type="text" name="marital_status" value="{{ old('marital_status') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Golongan Darah</label>
            <input type="text" name="blood_type" value="{{ old('blood_type') }}" class="form-control">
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
        @if($isAdmin)
            <div class="col-md-4">
                <label class="form-label">Pengaturan WFH</label>
                <div class="form-check mt-2">
                    <input type="hidden" name="is_ios_user" value="0">
                    <input class="form-check-input" type="checkbox" name="is_ios_user" value="1" id="is_ios_user"
                           @if(old('is_ios_user')) checked @endif>
                    <label class="form-check-label" for="is_ios_user">Pengguna iOS</label>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nomor Urut</label>
                <input type="number" name="sort_order" value="{{ old('sort_order') }}" class="form-control" min="0">
            </div>
        @endif

        <div class="col-md-4">
            <label class="form-label">Tipe ASN</label>
            <select name="tipe_asn" class="form-select">
                <option value="">(Pilih)</option>
                <option value="PNS" @if(old('tipe_asn') === 'PNS') selected @endif>PNS</option>
                <option value="CPNS" @if(old('tipe_asn') === 'CPNS') selected @endif>CPNS</option>
                <option value="PPPK" @if(old('tipe_asn') === 'PPPK') selected @endif>PPPK</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">TMT (PNS/CPNS)</label>
            <input type="date" name="join_date" value="{{ old('join_date') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Kontrak Dari (PPPK)</label>
            <input type="date" name="contract_start_date" value="{{ old('contract_start_date') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Kontrak Sampai Dengan (PPPK)</label>
            <input type="date" name="contract_end_date" value="{{ old('contract_end_date') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tukin Penuh (per bulan)</label>
            <input type="number" name="base_allowance" value="{{ old('base_allowance') }}" class="form-control" step="0.01" min="0">
        </div>
        <div class="col-md-4">
            <label class="form-label">Pendidikan Terakhir</label>
            <input type="text" name="last_education" value="{{ old('last_education') }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Pendidikan Saat Ini</label>
            <input type="text" name="current_education" value="{{ old('current_education') }}" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Foto</label>
            <input type="file" name="photo" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">KTP</label>
            <input type="file" name="ktp" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">KK</label>
            <input type="file" name="kk" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">NPWP</label>
            <input type="file" name="npwp" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">BPJS</label>
            <input type="file" name="bpjs" class="form-control">
        </div>

        <div class="col-md-12">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection
