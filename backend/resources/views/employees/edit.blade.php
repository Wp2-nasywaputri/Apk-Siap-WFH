@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Edit Pegawai</h1>

    <form method="post" action="{{ route('employees.update', $employee) }}" class="row g-3" enctype="multipart/form-data">
        @csrf
        @method('put')

        <div class="col-md-6">
            <label class="form-label">Nama</label>
            <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">NIP</label>
            <input type="text" name="nip" value="{{ old('nip', $employee->nip) }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label">NIK</label>
            <input type="text" name="nik" value="{{ old('nik', $employee->nik) }}" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Jenis Pegawai</label>
            <select name="employee_type_id" class="form-select" required>
                <option value="">Pilih Jenis</option>
                @foreach($types as $type)
                    <option value="{{ $type->id }}" @if(old('employee_type_id', $employee->employee_type_id) == $type->id) selected @endif>{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Jabatan</label>
            <input type="text" name="position" value="{{ old('position', $employee->position) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Unit Kerja</label>
            <input type="text" name="work_unit" value="{{ old('work_unit', $employee->work_unit) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Template Jadwal</label>
            <select name="schedule_template_id" class="form-select">
                <option value="">(Pilih Template)</option>
                @foreach($templates as $template)
                    <option value="{{ $template->id }}" @if(old('schedule_template_id', $employee->schedule_template_id) == $template->id) selected @endif>
                        {{ $template->name }} ({{ $template->type }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" name="place_of_birth" value="{{ old('place_of_birth', $employee->place_of_birth) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($employee->date_of_birth)->toDateString()) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Jenis Kelamin</label>
            <select name="gender" class="form-select">
                <option value="">Pilih</option>
                <option value="L" @if(old('gender', $employee->gender) === 'L') selected @endif>Laki-laki</option>
                <option value="P" @if(old('gender', $employee->gender) === 'P') selected @endif>Perempuan</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Agama</label>
            <input type="text" name="religion" value="{{ old('religion', $employee->religion) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Status Perkawinan</label>
            <input type="text" name="marital_status" value="{{ old('marital_status', $employee->marital_status) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Golongan Darah</label>
            <input type="text" name="blood_type" value="{{ old('blood_type', $employee->blood_type) }}" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">No. HP</label>
            <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="active" @if(old('status', $employee->status) === 'active') selected @endif>Aktif</option>
                <option value="inactive" @if(old('status', $employee->status) === 'inactive') selected @endif>Nonaktif</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="join_date" value="{{ old('join_date', optional($employee->join_date)->toDateString()) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tukin Penuh (per bulan)</label>
            <input type="number" name="base_allowance" value="{{ old('base_allowance', $employee->base_allowance) }}" class="form-control" step="0.01" min="0">
        </div>
        <div class="col-md-4">
            <label class="form-label">Pendidikan Terakhir</label>
            <input type="text" name="last_education" value="{{ old('last_education', $employee->last_education) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Pendidikan Saat Ini</label>
            <input type="text" name="current_education" value="{{ old('current_education', $employee->current_education) }}" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Foto</label>
            <input type="file" name="photo" class="form-control">
            @if($employee->photo_path)
                <small class="d-block mt-1">
                    <a href="{{ asset('storage/' . $employee->photo_path) }}" target="_blank">Lihat foto</a>
                </small>
            @endif
        </div>
        <div class="col-md-4">
            <label class="form-label">KTP</label>
            <input type="file" name="ktp" class="form-control">
            @if($employee->ktp_path)
                @php $ext = strtolower(pathinfo($employee->ktp_path, PATHINFO_EXTENSION)); @endphp
                <small class="d-block mt-1">
                    <a href="{{ asset('storage/' . $employee->ktp_path) }}" target="_blank">
                        Lihat KTP ({{ $ext === 'pdf' ? 'PDF' : 'gambar' }})
                    </a>
                </small>
            @endif
        </div>
        <div class="col-md-4">
            <label class="form-label">KK</label>
            <input type="file" name="kk" class="form-control">
            @if($employee->kk_path)
                @php $ext = strtolower(pathinfo($employee->kk_path, PATHINFO_EXTENSION)); @endphp
                <small class="d-block mt-1">
                    <a href="{{ asset('storage/' . $employee->kk_path) }}" target="_blank">
                        Lihat KK ({{ $ext === 'pdf' ? 'PDF' : 'gambar' }})
                    </a>
                </small>
            @endif
        </div>
        <div class="col-md-4">
            <label class="form-label">NPWP</label>
            <input type="file" name="npwp" class="form-control">
            @if($employee->npwp_path)
                @php $ext = strtolower(pathinfo($employee->npwp_path, PATHINFO_EXTENSION)); @endphp
                <small class="d-block mt-1">
                    <a href="{{ asset('storage/' . $employee->npwp_path) }}" target="_blank">
                        Lihat NPWP ({{ $ext === 'pdf' ? 'PDF' : 'gambar' }})
                    </a>
                </small>
            @endif
        </div>
        <div class="col-md-4">
            <label class="form-label">BPJS</label>
            <input type="file" name="bpjs" class="form-control">
            @if($employee->bpjs_path)
                @php $ext = strtolower(pathinfo($employee->bpjs_path, PATHINFO_EXTENSION)); @endphp
                <small class="d-block mt-1">
                    <a href="{{ asset('storage/' . $employee->bpjs_path) }}" target="_blank">
                        Lihat BPJS ({{ $ext === 'pdf' ? 'PDF' : 'gambar' }})
                    </a>
                </small>
            @endif
        </div>

        <div class="col-md-12">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address', $employee->address) }}</textarea>
        </div>

        <div class="col-md-6">
            <label class="form-label">Lokasi Rumah (latitude, longitude)</label>
            <input type="text" class="form-control" value="{{ $employee->home_latitude }}, {{ $employee->home_longitude }}" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label">Status Lokasi Rumah</label>
            <input type="text" class="form-control" value="{{ $employee->home_location_locked ? 'Terkunci (di-set dari aplikasi)' : 'Tidak terkunci (dapat diubah dari aplikasi)' }}" disabled>
        </div>

        @if(isset($isAdmin) && $isAdmin)
            <div class="col-12">
                <div class="form-check mt-2">
                    <input type="hidden" name="home_location_locked" value="0">
                    <input class="form-check-input" type="checkbox" name="home_location_locked" value="1" id="home_location_locked"
                           @if(old('home_location_locked', $employee->home_location_locked) == true) checked @endif>
                    <label class="form-check-label" for="home_location_locked">
                        Kunci lokasi rumah (jika dicentang, pegawai tidak bisa mengubah dari aplikasi)
                    </label>
                </div>
            </div>
        @endif

        <div class="col-md-6">
            <label class="form-label">Perangkat IMEI / Device ID</label>
            <input type="text" class="form-control" value="{{ $employee->device_imei }}" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label">Status Perangkat</label>
            <input type="text" class="form-control" value="{{ $employee->device_imei ? ($employee->device_imei_locked ? 'Terkunci pada perangkat ini' : 'Terdaftar, tidak dikunci (bisa pindah perangkat)') : 'Belum terdaftar' }}" disabled>
        </div>

        @if(isset($isAdmin) && $isAdmin)
            <div class="col-12">
                <div class="form-check mt-2">
                    <input type="hidden" name="device_imei_locked" value="0">
                    <input class="form-check-input" type="checkbox" name="device_imei_locked" value="1" id="device_imei_locked"
                           @if(old('device_imei_locked', $employee->device_imei_locked) == true) checked @endif>
                    <label class="form-check-label" for="device_imei_locked">
                        Kunci IMEI pada perangkat ini (jika dicentang, hanya bisa login dari perangkat ini)
                    </label>
                </div>
            </div>
        @endif

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection
