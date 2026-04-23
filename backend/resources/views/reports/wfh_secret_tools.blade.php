@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Secret Tools WFH (Superadmin)</h1>

    <div class="alert alert-warning">
        Menu ini hanya untuk keperluan pengujian dan debugging WFH. Gunakan dengan sangat hati-hati.
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">Status White List Pegawai</h5>
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>NIK</th>
                        <th>Whitelist WFH</th>
                        <th>Lokasi Rumah</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td>{{ $emp->name }}</td>
                            <td>{{ $emp->nip ?: '-' }}</td>
                            <td>{{ $emp->nik ?: '-' }}</td>
                            <td>{{ $emp->wfh_whitelist ? 'YA' : 'TIDAK' }}</td>
                            <td>
                                @if($emp->home_latitude !== null && $emp->home_longitude !== null)
                                    {{ number_format($emp->home_latitude, 6, ',', '.') }},
                                    {{ number_format($emp->home_longitude, 6, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data pegawai</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <form method="post" action="{{ route('secret.wfh.tools.whitelist') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Pegawai</label>
                    <select name="employee_id" class="form-select">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">
                                {{ $emp->name }} ({{ $emp->nip ?: $emp->nik ?: '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status White List</label>
                    <select name="wfh_whitelist" class="form-select">
                        <option value="0">Tidak Whitelist</option>
                        <option value="1">Whitelist</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Simpan Status</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">Otomatisasi Tracking WFH (Incremental)</h5>
            <p class="text-muted" style="font-size: 0.9rem;">
                Sistem akan menggenerate 60 titik lokasi secara otomatis setiap jam (08:00 - 16:00) 
                untuk semua pegawai yang statusnya <strong>Whitelist WFH</strong>.
            </p>
            <div class="alert alert-info py-2" style="font-size: 0.85rem;">
                <i class="bi bi-info-circle me-1"></i>
                Status: <strong>Aktif</strong> (Berjalan via Task Scheduler setiap jam).
                Hanya menggunakan maksimal 20 koordinat unik per hari agar pergerakan terlihat natural.
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Generate Dummy Tracking WFH</h5>
            <p class="text-muted" style="font-size: 0.9rem;">
                Fitur ini akan menghapus dan mengisi ulang log lokasi untuk tanggal yang dipilih
                dengan pergerakan acak maksimal 2 KM dari rumah pegawai.
            </p>
            <form method="post" action="{{ route('secret.wfh.tools.dummy') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Pegawai</label>
                    <select name="employee_id" class="form-select">
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">
                                {{ $emp->name }} ({{ $emp->nip ?: $emp->nik ?: '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" value="{{ now()->toDateString() }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jumlah Titik</label>
                    <input type="number" name="points" value="480" min="10" max="480" class="form-control">
                    <small class="text-muted">Maksimal 480 titik (8 jam)</small>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-danger w-100">Generate Dummy Tracking</button>
                </div>
            </form>
        </div>
    </div>
@endsection

