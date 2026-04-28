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
            <label class="form-label">Golongan</label>
            <input type="text" name="golongan" value="{{ old('golongan', $employee->golongan) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Unit Kerja</label>
            <input type="text" name="work_unit" value="{{ old('work_unit', $employee->work_unit) }}" class="form-control">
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
        @if(isset($isAdmin) && $isAdmin)
            <div class="col-md-4">
                <label class="form-label">Pengaturan WFH</label>
                <div class="form-check mt-2">
                    <input type="hidden" name="is_ios_user" value="0">
                    <input class="form-check-input" type="checkbox" name="is_ios_user" value="1" id="is_ios_user"
                           @if(old('is_ios_user', $employee->is_ios_user) ) checked @endif>
                    <label class="form-check-label" for="is_ios_user">Pengguna iOS</label>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nomor Urut</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $employee->sort_order) }}" class="form-control" min="0">
            </div>
        @endif

        <div class="col-md-4">
            <label class="form-label">Tipe ASN</label>
            <select name="tipe_asn" class="form-select">
                <option value="">(Pilih)</option>
                <option value="PNS" @if(old('tipe_asn', $employee->tipe_asn) === 'PNS') selected @endif>PNS</option>
                <option value="CPNS" @if(old('tipe_asn', $employee->tipe_asn) === 'CPNS') selected @endif>CPNS</option>
                <option value="PPPK" @if(old('tipe_asn', $employee->tipe_asn) === 'PPPK') selected @endif>PPPK</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">TMT (PNS/CPNS)</label>
            <input type="date" name="join_date" value="{{ old('join_date', optional($employee->join_date)->toDateString()) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Kontrak Dari (PPPK)</label>
            <input type="date" name="contract_start_date" value="{{ old('contract_start_date', optional($employee->contract_start_date)->toDateString()) }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Kontrak Sampai Dengan (PPPK)</label>
            <input type="date" name="contract_end_date" value="{{ old('contract_end_date', optional($employee->contract_end_date)->toDateString()) }}" class="form-control">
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
            <input type="file" name="photo" id="inputPhoto" class="form-control">
            <div class="mt-2">
                <img id="previewPhoto" src="{{ $employee->photo_path ? asset('storage/' . $employee->photo_path) : '' }}" alt="Preview Foto" class="img-fluid rounded" style="max-height: 160px; @if(!$employee->photo_path)display:none;@endif">
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label">KTP</label>
            <input type="file" name="ktp" id="inputKtp" class="form-control">
            @if($employee->ktp_path)
                @php $ext = strtolower(pathinfo($employee->ktp_path, PATHINFO_EXTENSION)); @endphp
                <div class="mt-2">
                    @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                        <img id="previewKtpExisting" src="{{ asset('storage/' . $employee->ktp_path) }}" alt="Preview KTP" class="img-fluid rounded" style="max-height: 160px;">
                    @else
                        <a href="{{ asset('storage/' . $employee->ktp_path) }}" target="_blank">Lihat KTP ({{ strtoupper($ext) }})</a>
                    @endif
                </div>
            @endif
        </div>
        <div class="col-md-4">
            <label class="form-label">KK</label>
            <input type="file" name="kk" id="inputKk" class="form-control">
            @if($employee->kk_path)
                @php $ext = strtolower(pathinfo($employee->kk_path, PATHINFO_EXTENSION)); @endphp
                <div class="mt-2">
                    @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                        <img id="previewKkExisting" src="{{ asset('storage/' . $employee->kk_path) }}" alt="Preview KK" class="img-fluid rounded" style="max-height: 160px;">
                    @else
                        <a href="{{ asset('storage/' . $employee->kk_path) }}" target="_blank">Lihat KK ({{ strtoupper($ext) }})</a>
                    @endif
                </div>
            @endif
        </div>
        <div class="col-md-4">
            <label class="form-label">NPWP</label>
            <input type="file" name="npwp" id="inputNpwp" class="form-control">
            @if($employee->npwp_path)
                @php $ext = strtolower(pathinfo($employee->npwp_path, PATHINFO_EXTENSION)); @endphp
                <div class="mt-2">
                    @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                        <img id="previewNpwpExisting" src="{{ asset('storage/' . $employee->npwp_path) }}" alt="Preview NPWP" class="img-fluid rounded" style="max-height: 160px;">
                    @else
                        <a href="{{ asset('storage/' . $employee->npwp_path) }}" target="_blank">Lihat NPWP ({{ strtoupper($ext) }})</a>
                    @endif
                </div>
            @endif
        </div>
        <div class="col-md-4">
            <label class="form-label">BPJS</label>
            <input type="file" name="bpjs" id="inputBpjs" class="form-control">
            @if($employee->bpjs_path)
                @php $ext = strtolower(pathinfo($employee->bpjs_path, PATHINFO_EXTENSION)); @endphp
                <div class="mt-2">
                    @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                        <img id="previewBpjsExisting" src="{{ asset('storage/' . $employee->bpjs_path) }}" alt="Preview BPJS" class="img-fluid rounded" style="max-height: 160px;">
                    @else
                        <a href="{{ asset('storage/' . $employee->bpjs_path) }}" target="_blank">Lihat BPJS ({{ strtoupper($ext) }})</a>
                    @endif
                </div>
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
                    <input class="form-check-input" type="checkbox"
                           name="home_location_locked" value="1" id="home_location_locked"
                           @if($employee->home_location_locked) checked @endif>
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
                    <input class="form-check-input" type="checkbox"
                           name="device_imei_locked" value="1" id="device_imei_locked"
                           @if($employee->device_imei_locked) checked @endif>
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
    <script>
        function setupPreview(inputId, previewId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            if (!input || !preview) return;
            input.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) {
                    preview.style.display = 'none';
                    preview.src = '';
                    return;
                }
                const ext = file.name.split('.').pop().toLowerCase();
                if (['jpg','jpeg','png','gif','webp'].indexOf(ext) === -1) {
                    preview.style.display = 'none';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            setupPreview('inputPhoto', 'previewPhoto');
            setupPreview('inputKtp', 'previewKtpExisting');
            setupPreview('inputKk', 'previewKkExisting');
            setupPreview('inputNpwp', 'previewNpwpExisting');
            setupPreview('inputBpjs', 'previewBpjsExisting');
        });
    </script>
@endsection
