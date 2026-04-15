@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Generate Jadwal Pegawai</h1>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="{{ route('schedule.generate.store') }}" class="row g-3">
                        @csrf

                        <div class="col-md-4">
                            <label class="form-label">Tahun</label>
                            <input type="number" name="year" value="{{ old('year', $year) }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Bulan</label>
                            <input type="number" name="month" value="{{ old('month', $month) }}" class="form-control" min="1" max="12" required>
                        </div>

                        <div class="col-12">
                            <p class="text-muted mb-2" style="font-size: 0.9rem;">
                                Proses ini akan membuat jadwal kerja di tabel jadwal pegawai
                                untuk semua pegawai aktif yang sudah memiliki Template Jadwal.
                            </p>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Generate Jadwal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

