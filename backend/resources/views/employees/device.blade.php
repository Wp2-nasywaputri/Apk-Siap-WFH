@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Lokasi &amp; Perangkat</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <strong>Nama</strong>: {{ $employee->name }}<br>
                <strong>NIP</strong>: {{ $employee->nip }}<br>
                <strong>NIK</strong>: {{ $employee->nik }}
            </div>

            <form method="post" action="{{ route('employees.device.update', $employee) }}">
                @csrf
                @method('put')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Home Latitude</label>
                        <input type="number" step="0.0000001" name="home_latitude" class="form-control"
                               value="{{ old('home_latitude', $employee->home_latitude) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Home Longitude</label>
                        <input type="number" step="0.0000001" name="home_longitude" class="form-control"
                               value="{{ old('home_longitude', $employee->home_longitude) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Lokasi Rumah</label>
                        <input type="text" class="form-control"
                               value="{{ $employee->home_location_locked ? 'Terkunci (tidak bisa diubah dari aplikasi)' : 'Tidak terkunci (bisa diubah dari aplikasi)' }}"
                               disabled>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check mt-4">
                            <input type="hidden" name="home_location_locked" value="0">
                            <input class="form-check-input" type="checkbox" name="home_location_locked" value="1"
                                   id="home_location_locked"
                                   @if(old('home_location_locked', $employee->home_location_locked) == true) checked @endif>
                            <label class="form-check-label" for="home_location_locked">
                                Kunci lokasi rumah
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Perangkat IMEI / Device ID</label>
                        <input type="text" name="device_imei" class="form-control"
                               value="{{ old('device_imei', $employee->device_imei) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status Perangkat</label>
                        <input type="text" class="form-control"
                               value="{{ $employee->device_imei ? ($employee->device_imei_locked ? 'Terkunci pada perangkat ini' : 'Terdaftar, tidak dikunci') : 'Belum terdaftar' }}"
                               disabled>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check mt-4">
                            <input type="hidden" name="device_imei_locked" value="0">
                            <input class="form-check-input" type="checkbox" name="device_imei_locked" value="1"
                                   id="device_imei_locked"
                                   @if(old('device_imei_locked', $employee->device_imei_locked) == true) checked @endif>
                            <label class="form-check-label" for="device_imei_locked">
                                Kunci IMEI pada perangkat ini
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection

