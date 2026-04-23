@extends('layouts.app')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    <h1 class="h4 mb-3">Detail Pegawai</h1>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    @if($employee->photo_path)
                        <img src="{{ asset('storage/' . $employee->photo_path) }}" alt="Foto Pegawai" class="img-fluid rounded mb-2">
                    @else
                        <div class="border rounded d-flex align-items-center justify-content-center mb-2"
                             style="width: 100%; max-width: 220px; height: 220px; background-color: #f8f9fa;">
                            <span class="text-muted">Tidak ada foto</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-9">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <div><strong>Nama</strong>: {{ $employee->name }}</div>
                            <div><strong>NIP</strong>: {{ $employee->nip }}</div>
                            <div><strong>NIK</strong>: {{ $employee->nik }}</div>
                            <div><strong>Jenis Pegawai</strong>: {{ optional($employee->type)->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <div><strong>Jabatan</strong>: {{ $employee->position }}</div>
                            <div><strong>Golongan</strong>: {{ $employee->golongan }}</div>
                            <div><strong>Unit Kerja</strong>: {{ $employee->work_unit }}</div>
                            <div><strong>Status</strong>: {{ $employee->status === 'active' ? 'Aktif' : 'Nonaktif' }}</div>
                            <div><strong>Tipe ASN</strong>: {{ $employee->tipe_asn }}</div>
                            <div><strong>TMT (PNS/CPNS)</strong>: {{ optional($employee->join_date)->format('d-m-Y') }}</div>
                            <div><strong>Kontrak PPPK</strong>:
                                @if($employee->contract_start_date || $employee->contract_end_date)
                                    {{ optional($employee->contract_start_date)->format('d-m-Y') }}
                                    @if($employee->contract_start_date || $employee->contract_end_date)
                                        s/d {{ optional($employee->contract_end_date)->format('d-m-Y') }}
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <div><strong>Tempat, Tanggal Lahir</strong>:
                                {{ $employee->place_of_birth }}
                                @if($employee->date_of_birth)
                                    , {{ $employee->date_of_birth->format('d-m-Y') }}
                                @endif
                            </div>
                            <div><strong>Jenis Kelamin</strong>: {{ $employee->gender }}</div>
                            <div><strong>Agama</strong>: {{ $employee->religion }}</div>
                        </div>
                        <div class="col-md-6">
                            <div><strong>Status Perkawinan</strong>: {{ $employee->marital_status }}</div>
                            <div><strong>Golongan Darah</strong>: {{ $employee->blood_type }}</div>
                            <div><strong>No. HP</strong>: {{ $employee->phone }}</div>
                            <div><strong>Email</strong>: {{ $employee->email }}</div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div><strong>Pendidikan Terakhir</strong>: {{ $employee->last_education }}</div>
                        <div><strong>Pendidikan Saat Ini</strong>: {{ $employee->current_education }}</div>
                    </div>
                    <div class="mb-2">
                        @if($employee->mock_gps_detected)
                            <span class="badge bg-danger">
                                Pernah terdeteksi menggunakan GPS palsu
                            </span>
                            @if($employee->mock_gps_last_at)
                                <span class="text-muted ms-2" style="font-size: 0.85rem;">
                                    Terakhir: {{ $employee->mock_gps_last_at->format('d-m-Y H:i') }}
                                </span>
                            @endif
                        @else
                            <span class="badge bg-success">
                                Belum terdeteksi menggunakan GPS palsu
                            </span>
                        @endif
                    </div>
                    <div class="mb-2">
                        <strong>Alamat</strong>:
                        <div>{{ $employee->address }}</div>
                    </div>
                    @php
                        $user = auth()->user();
                        $canEdit = false;
                        if ($user) {
                            if ($user->isAdmin() || $user->isEmployee()) {
                                $canEdit = true;
                            }
                        }
                    @endphp
                    @if($canEdit)
                        <div class="mt-3">
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-primary">
                                Edit Data Induk
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            Dokumen Utama
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    @if($employee->ktp_path)
                        @php $ext = strtolower(pathinfo($employee->ktp_path, PATHINFO_EXTENSION)); @endphp
                        <div class="mb-2">
                            <strong>KTP:</strong>
                            <a href="{{ asset('storage/' . $employee->ktp_path) }}" target="_blank">
                                Lihat {{ $ext === 'pdf' ? 'PDF' : 'gambar' }}
                            </a>
                        </div>
                    @endif
                    @if($employee->kk_path)
                        @php $ext = strtolower(pathinfo($employee->kk_path, PATHINFO_EXTENSION)); @endphp
                        <div class="mb-2">
                            <strong>KK:</strong>
                            <a href="{{ asset('storage/' . $employee->kk_path) }}" target="_blank">
                                Lihat {{ $ext === 'pdf' ? 'PDF' : 'gambar' }}
                            </a>
                        </div>
                    @endif
                </div>
                <div class="col-md-6">
                    @if($employee->npwp_path)
                        @php $ext = strtolower(pathinfo($employee->npwp_path, PATHINFO_EXTENSION)); @endphp
                        <div class="mb-2">
                            <strong>NPWP:</strong>
                            <a href="{{ asset('storage/' . $employee->npwp_path) }}" target="_blank">
                                Lihat {{ $ext === 'pdf' ? 'PDF' : 'gambar' }}
                            </a>
                        </div>
                    @endif
                    @if($employee->bpjs_path)
                        @php $ext = strtolower(pathinfo($employee->bpjs_path, PATHINFO_EXTENSION)); @endphp
                        <div class="mb-2">
                            <strong>BPJS:</strong>
                            <a href="{{ asset('storage/' . $employee->bpjs_path) }}" target="_blank">
                                Lihat {{ $ext === 'pdf' ? 'PDF' : 'gambar' }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('employees.report.detail', $employee) }}" class="btn btn-outline-secondary btn-sm">
            Cetak Data Induk & Riwayat (PDF)
        </a>
        <a href="{{ route('employees.archive', $employee) }}" class="btn btn-outline-primary btn-sm">
            Unduh Bundel Arsip (ZIP)
        </a>
    </div>

    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-pendidikan" type="button" role="tab">
                Riwayat Pendidikan
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-jabatan" type="button" role="tab">
                Riwayat Jabatan
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pangkat" type="button" role="tab">
                Riwayat Pangkat
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-penempatan" type="button" role="tab">
                Riwayat Penempatan
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-diklat" type="button" role="tab">
                Riwayat Diklat
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-pelanggaran" type="button" role="tab">
                Riwayat Pelanggaran
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-anak" type="button" role="tab">
                Riwayat Keluarga
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-tugas-belajar" type="button" role="tab">
                Riwayat Tugas Belajar (TBL)
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-lembur" type="button" role="tab">
                Riwayat Lembur
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tab-pendidikan" role="tabpanel">
            <form method="post" action="{{ route('employees.education.store', $employee) }}" class="row g-2 mb-3" enctype="multipart/form-data">
                @csrf
                <div class="col-md-2">
                    <input type="text" name="level" class="form-control form-control-sm" placeholder="Jenjang" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="institution_name" class="form-control form-control-sm" placeholder="Nama Instansi" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="major" class="form-control form-control-sm" placeholder="Jurusan">
                </div>
                <div class="col-md-1">
                    <input type="number" name="year_start" class="form-control form-control-sm" placeholder="Masuk">
                </div>
                <div class="col-md-1">
                    <input type="number" name="year_end" class="form-control form-control-sm" placeholder="Lulus">
                </div>
                <div class="col-md-1">
                    <input type="text" name="gpa" class="form-control form-control-sm" placeholder="IPK">
                </div>
                <div class="col-md-1">
                    <div class="form-check pt-1">
                        <input class="form-check-input" type="checkbox" name="is_last" value="1" id="isLastCheck">
                        <label class="form-check-label small" for="isLastCheck">
                            Terakhir
                        </label>
                    </div>
                </div>
                <div class="col-md-2">
                    <input type="file" name="ijazah" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Jenjang</th>
                        <th>Instansi</th>
                        <th>Jurusan</th>
                        <th>Tahun Masuk</th>
                        <th>Tahun Lulus</th>
                        <th>IPK</th>
                        <th>Terakhir</th>
                        <th>Dokumen</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employee->educationHistories as $item)
                        <tr>
                            <td>{{ $item->level }}</td>
                            <td>{{ $item->institution_name }}</td>
                            <td>{{ $item->major }}</td>
                            <td>{{ $item->year_start }}</td>
                            <td>{{ $item->year_end }}</td>
                            <td>{{ $item->gpa }}</td>
                            <td>{{ $item->is_last ? 'Ya' : '' }}</td>
                            <td>
                                @if($item->certificate_path)
                                    <a href="{{ asset('storage/' . $item->certificate_path) }}" target="_blank">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditEducation" 
                                            data-item="{{ json_encode($item) }}"
                                            data-url="{{ route('employees.education.update', $item) }}">
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('employees.education.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat pendidikan ini?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Belum ada riwayat pendidikan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-jabatan" role="tabpanel">
            <form method="post" action="{{ route('employees.job.store', $employee) }}" class="row g-2 mb-3" enctype="multipart/form-data">
                @csrf
                <div class="col-md-3">
                    <input type="text" name="position" class="form-control form-control-sm" placeholder="Jabatan" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="work_unit" class="form-control form-control-sm" placeholder="Unit Kerja">
                </div>
                <div class="col-md-2">
                    <input type="date" name="start_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <input type="date" name="end_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <input type="text" name="decree_number" class="form-control form-control-sm" placeholder="No. SK">
                </div>
                <div class="col-md-3">
                    <input type="file" name="sk" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Jabatan</th>
                        <th>Unit Kerja</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>No. SK</th>
                        <th>Dokumen</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employee->jobHistories as $item)
                        <tr>
                            <td>{{ $item->position }}</td>
                            <td>{{ $item->work_unit }}</td>
                            <td>{{ optional($item->start_date)->format('d-m-Y') }}</td>
                            <td>{{ optional($item->end_date)->format('d-m-Y') }}</td>
                            <td>{{ $item->decree_number }}</td>
                            <td>
                                @if($item->decree_path)
                                    <a href="{{ asset('storage/' . $item->decree_path) }}" target="_blank">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditJob" 
                                            data-item="{{ json_encode($item) }}"
                                            data-url="{{ route('employees.job.update', $item) }}">
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('employees.job.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat jabatan ini?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada riwayat jabatan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-pangkat" role="tabpanel">
            <form method="post" action="{{ route('employees.rank.store', $employee) }}" class="row g-2 mb-3" enctype="multipart/form-data">
                @csrf
                <div class="col-md-3">
                    <input type="text" name="rank" class="form-control form-control-sm" placeholder="Pangkat" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="grade" class="form-control form-control-sm" placeholder="Golongan">
                </div>
                <div class="col-md-2">
                    <input type="date" name="effective_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <input type="text" name="decree_number" class="form-control form-control-sm" placeholder="No. SK">
                </div>
                <div class="col-md-3">
                    <input type="file" name="sk" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Pangkat</th>
                        <th>Golongan</th>
                        <th>Tanggal Berlaku</th>
                        <th>No. SK</th>
                        <th>Dokumen</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employee->rankHistories as $item)
                        <tr>
                            <td>{{ $item->rank }}</td>
                            <td>{{ $item->grade }}</td>
                            <td>{{ optional($item->effective_date)->format('d-m-Y') }}</td>
                            <td>{{ $item->decree_number }}</td>
                            <td>
                                @if($item->decree_path)
                                    <a href="{{ asset('storage/' . $item->decree_path) }}" target="_blank">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditRank" 
                                            data-item="{{ json_encode($item) }}"
                                            data-url="{{ route('employees.rank.update', $item) }}">
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('employees.rank.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat pangkat ini?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada riwayat pangkat.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-penempatan" role="tabpanel">
            <form method="post" action="{{ route('employees.placement.store', $employee) }}" class="row g-2 mb-3" enctype="multipart/form-data">
                @csrf
                <div class="col-md-3">
                    <input type="text" name="work_unit" class="form-control form-control-sm" placeholder="Unit Kerja" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="position" class="form-control form-control-sm" placeholder="Jabatan">
                </div>
                <div class="col-md-2">
                    <input type="date" name="start_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <input type="date" name="end_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <input type="text" name="notes" class="form-control form-control-sm" placeholder="Keterangan">
                </div>
                <div class="col-md-3">
                    <input type="file" name="sk" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Unit Kerja</th>
                        <th>Jabatan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Catatan</th>
                        <th>Dokumen</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employee->placementHistories as $item)
                        <tr>
                            <td>{{ $item->work_unit }}</td>
                            <td>{{ $item->position }}</td>
                            <td>{{ optional($item->start_date)->format('d-m-Y') }}</td>
                            <td>{{ optional($item->end_date)->format('d-m-Y') }}</td>
                            <td>{{ $item->notes }}</td>
                            <td>
                                @if($item->decree_path)
                                    <a href="{{ asset('storage/' . $item->decree_path) }}" target="_blank">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditPlacement" 
                                            data-item="{{ json_encode($item) }}"
                                            data-url="{{ route('employees.placement.update', $item) }}">
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('employees.placement.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat penempatan ini?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada riwayat penempatan.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-diklat" role="tabpanel">
            <form method="post" action="{{ route('employees.training.store', $employee) }}" class="row g-2 mb-3" enctype="multipart/form-data">
                @csrf
                <div class="col-md-3">
                    <input type="text" name="training_name" class="form-control form-control-sm" placeholder="Nama Diklat" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="organizer" class="form-control form-control-sm" placeholder="Penyelenggara">
                </div>
                <div class="col-md-2">
                    <input type="date" name="start_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <input type="date" name="end_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <input type="file" name="sertifikat" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Nama Diklat</th>
                        <th>Penyelenggara</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Dokumen</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employee->trainingHistories as $item)
                        <tr>
                            <td>{{ $item->training_name }}</td>
                            <td>{{ $item->organizer }}</td>
                            <td>{{ optional($item->start_date)->format('d-m-Y') }}</td>
                            <td>{{ optional($item->end_date)->format('d-m-Y') }}</td>
                            <td>
                                @if($item->certificate_path)
                                    <a href="{{ asset('storage/' . $item->certificate_path) }}" target="_blank">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditTraining" 
                                            data-item="{{ json_encode($item) }}"
                                            data-url="{{ route('employees.training.update', $item) }}">
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('employees.training.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat diklat ini?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada riwayat diklat.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-pelanggaran" role="tabpanel">
            <form method="post" action="{{ route('employees.violation.store', $employee) }}" class="row g-2 mb-3" enctype="multipart/form-data">
                @csrf
                <div class="col-md-3">
                    <input type="text" name="violation_type" class="form-control form-control-sm" placeholder="Jenis Pelanggaran" required>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <input type="text" name="sanction" class="form-control form-control-sm" placeholder="Sanksi">
                </div>
                <div class="col-md-4">
                    <input type="text" name="notes" class="form-control form-control-sm" placeholder="Keterangan">
                </div>
                <div class="col-md-3">
                    <input type="file" name="bukti" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Jenis Pelanggaran</th>
                        <th>Tanggal</th>
                        <th>Sanksi</th>
                        <th>Catatan</th>
                        <th>Dokumen</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employee->violationHistories as $item)
                        <tr>
                            <td>{{ $item->violation_type }}</td>
                            <td>{{ optional($item->date)->format('d-m-Y') }}</td>
                            <td>{{ $item->sanction }}</td>
                            <td>{{ $item->notes }}</td>
                            <td>
                                @if($item->evidence_path)
                                    <a href="{{ asset('storage/' . $item->evidence_path) }}" target="_blank">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditViolation" 
                                            data-item="{{ json_encode($item) }}"
                                            data-url="{{ route('employees.violation.update', $item) }}">
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('employees.violation.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat pelanggaran ini?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada riwayat pelanggaran.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-anak" role="tabpanel">
            <form method="post" action="{{ route('employees.child.store', $employee) }}" class="row g-2 mb-3" enctype="multipart/form-data">
                @csrf
                <div class="col-md-3">
                    <input type="text" name="child_name" class="form-control form-control-sm" placeholder="Nama Anggota Keluarga" required>
                </div>
                <div class="col-md-3">
                    <select name="relationship" class="form-select form-select-sm" required>
                        <option value="">Status Hubungan</option>
                        <option value="Istri">Istri</option>
                        <option value="Suami">Suami</option>
                        <option value="Anak">Anak</option>
                        <option value="Ayah">Ayah</option>
                        <option value="Ibu">Ibu</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="birth_date" class="form-control form-control-sm" placeholder="Tanggal Lahir">
                </div>
                <div class="col-md-3">
                    <input type="file" name="akta" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Nama Anak</th>
                        <th>Hubungan</th>
                        <th>Tanggal Lahir</th>
                        <th>Dokumen</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employee->childrenBirthCertificates as $item)
                        <tr>
                            <td>{{ $item->child_name }}</td>
                            <td>{{ $item->relationship }}</td>
                            <td>{{ optional($item->birth_date)->format('d-m-Y') }}</td>
                            <td>
                                @if($item->certificate_path)
                                    <a href="{{ asset('storage/' . $item->certificate_path) }}" target="_blank">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditChild" 
                                            data-item="{{ json_encode($item) }}"
                                            data-url="{{ route('employees.child.update', $item) }}">
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('employees.child.destroy', $item) }}" onsubmit="return confirm('Hapus data keluarga ini?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data riwayat keluarga.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-tugas-belajar" role="tabpanel">
            <form method="post" action="{{ route('employees.study_assignment.store', $employee) }}" class="row g-2 mb-3">
                @csrf
                <div class="col-md-2">
                    <label class="form-label small">Tgl Mulai</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Tgl Selesai</label>
                    <input type="date" name="end_date" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Instansi/Kampus</label>
                    <input type="text" name="institution_name" class="form-control form-control-sm" placeholder="Nama Kampus">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Jurusan</label>
                    <input type="text" name="major" class="form-control form-control-sm" placeholder="Jurusan">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">No. SK</label>
                    <input type="text" name="decree_number" class="form-control form-control-sm" placeholder="Nomor SK">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Tgl Mulai</th>
                        <th>Tgl Selesai</th>
                        <th>Kampus</th>
                        <th>Jurusan</th>
                        <th>No. SK</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employee->studyAssignments as $item)
                        <tr>
                            <td>{{ optional($item->start_date)->format('d-m-Y') }}</td>
                            <td>{{ optional($item->end_date)->format('d-m-Y') }}</td>
                            <td>{{ $item->institution_name }}</td>
                            <td>{{ $item->major }}</td>
                            <td>{{ $item->decree_number }}</td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditStudyAssignment" 
                                            data-item="{{ json_encode($item) }}"
                                            data-url="{{ route('employees.study_assignment.update', $item) }}">
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('employees.study_assignment.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat tugas belajar ini?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada riwayat tugas belajar.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-lembur" role="tabpanel">
            <form method="post" action="{{ route('employees.overtime.store', $employee) }}" class="row g-2 mb-3">
                @csrf
                <div class="col-md-2">
                    <label class="form-label small">Tanggal</label>
                    <input type="date" name="date" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-1">
                    <label class="form-label small">Mulai</label>
                    <input type="time" name="start_time" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <label class="form-label small">Selesai</label>
                    <input type="time" name="end_time" class="form-control form-control-sm">
                </div>
                <div class="col-md-1">
                    <label class="form-label small">Durasi(m)</label>
                    <input type="number" name="duration_minutes" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">No. Surat Tugas Lembur</label>
                    <input type="text" name="letter_number" class="form-control form-control-sm" placeholder="Nomor Surat Tugas" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm" required>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Tambah</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle">
                    <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Durasi</th>
                        <th>No. Surat Tugas</th>
                        <th>Status</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employee->overtimes as $item)
                        <tr>
                            <td>{{ optional($item->date)->format('d-m-Y') }}</td>
                            <td>{{ $item->start_time }} - {{ $item->end_time }}</td>
                            <td>{{ $item->duration_minutes }} menit</td>
                            <td>{{ $item->letter_number }}</td>
                            <td>
                                @if($item->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($item->status === 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditOvertime" 
                                            data-item="{{ json_encode($item) }}"
                                            data-url="{{ route('employees.overtime.update', $item) }}">
                                        Edit
                                    </button>
                                    <form method="post" action="{{ route('employees.overtime.destroy', $item) }}" onsubmit="return confirm('Hapus riwayat lembur ini?');">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada riwayat lembur.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals for Editing -->
    @include('employees.modals.edit_education')
    @include('employees.modals.edit_job')
    @include('employees.modals.edit_rank')
    @include('employees.modals.edit_placement')
    @include('employees.modals.edit_training')
    @include('employees.modals.edit_violation')
    @include('employees.modals.edit_child')
    @include('employees.modals.edit_study_assignment')
    @include('employees.modals.edit_overtime')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Helper to fill modal fields
            const setupModal = (modalId, callback) => {
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.addEventListener('show.bs.modal', function(event) {
                        const button = event.relatedTarget;
                        const item = JSON.parse(button.getAttribute('data-item'));
                        const url = button.getAttribute('data-url');
                        const form = modal.querySelector('form');
                        form.setAttribute('action', url);
                        callback(modal, item);
                    });
                }
            };

            setupModal('modalEditEducation', (modal, item) => {
                modal.querySelector('[name="level"]').value = item.level;
                modal.querySelector('[name="institution_name"]').value = item.institution_name;
                modal.querySelector('[name="major"]').value = item.major;
                modal.querySelector('[name="year_start"]').value = item.year_start;
                modal.querySelector('[name="year_end"]').value = item.year_end;
                modal.querySelector('[name="gpa"]').value = item.gpa;
                modal.querySelector('[name="is_last"]').checked = !!item.is_last;
            });

            setupModal('modalEditJob', (modal, item) => {
                modal.querySelector('[name="position"]').value = item.position;
                modal.querySelector('[name="work_unit"]').value = item.work_unit;
                modal.querySelector('[name="start_date"]').value = item.start_date ? item.start_date.split(' ')[0] : '';
                modal.querySelector('[name="end_date"]').value = item.end_date ? item.end_date.split(' ')[0] : '';
                modal.querySelector('[name="decree_number"]').value = item.decree_number;
            });

            setupModal('modalEditRank', (modal, item) => {
                modal.querySelector('[name="rank"]').value = item.rank;
                modal.querySelector('[name="grade"]').value = item.grade;
                modal.querySelector('[name="effective_date"]').value = item.effective_date ? item.effective_date.split(' ')[0] : '';
                modal.querySelector('[name="decree_number"]').value = item.decree_number;
            });

            setupModal('modalEditPlacement', (modal, item) => {
                modal.querySelector('[name="work_unit"]').value = item.work_unit;
                modal.querySelector('[name="position"]').value = item.position;
                modal.querySelector('[name="start_date"]').value = item.start_date ? item.start_date.split(' ')[0] : '';
                modal.querySelector('[name="end_date"]').value = item.end_date ? item.end_date.split(' ')[0] : '';
                modal.querySelector('[name="notes"]').value = item.notes;
            });

            setupModal('modalEditTraining', (modal, item) => {
                modal.querySelector('[name="training_name"]').value = item.training_name;
                modal.querySelector('[name="organizer"]').value = item.organizer;
                modal.querySelector('[name="start_date"]').value = item.start_date ? item.start_date.split(' ')[0] : '';
                modal.querySelector('[name="end_date"]').value = item.end_date ? item.end_date.split(' ')[0] : '';
            });

            setupModal('modalEditViolation', (modal, item) => {
                modal.querySelector('[name="violation_type"]').value = item.violation_type;
                modal.querySelector('[name="date"]').value = item.date ? item.date.split(' ')[0] : '';
                modal.querySelector('[name="sanction"]').value = item.sanction;
                modal.querySelector('[name="notes"]').value = item.notes;
            });

            setupModal('modalEditChild', (modal, item) => {
                modal.querySelector('[name="child_name"]').value = item.child_name;
                modal.querySelector('[name="relationship"]').value = item.relationship;
                modal.querySelector('[name="birth_date"]').value = item.birth_date ? item.birth_date.split(' ')[0] : '';
            });

            setupModal('modalEditStudyAssignment', (modal, item) => {
                modal.querySelector('[name="start_date"]').value = item.start_date ? item.start_date.split(' ')[0] : '';
                modal.querySelector('[name="end_date"]').value = item.end_date ? item.end_date.split(' ')[0] : '';
                modal.querySelector('[name="institution_name"]').value = item.institution_name;
                modal.querySelector('[name="major"]').value = item.major;
                modal.querySelector('[name="decree_number"]').value = item.decree_number;
                modal.querySelector('[name="description"]').value = item.description;
            });

            setupModal('modalEditOvertime', (modal, item) => {
                modal.querySelector('[name="date"]').value = item.date ? item.date.split(' ')[0] : '';
                modal.querySelector('[name="start_time"]').value = item.start_time;
                modal.querySelector('[name="end_time"]').value = item.end_time;
                modal.querySelector('[name="duration_minutes"]').value = item.duration_minutes;
                modal.querySelector('[name="letter_number"]').value = item.letter_number;
                modal.querySelector('[name="status"]').value = item.status;
            });
        });
    </script>
@endsection
