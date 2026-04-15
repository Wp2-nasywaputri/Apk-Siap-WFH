@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Pengaturan Potongan Tukin & Lembur</h1>

    <form method="post" action="{{ route('settings.performance.update') }}" class="row g-3">
        @csrf

        <div class="col-md-3">
            <label class="form-label">Potongan Telat (% per kejadian)</label>
            <input type="number" name="penalty_percent_late"
                   value="{{ old('penalty_percent_late', $settings['penalty_percent_late']->value ?? 1) }}"
                   class="form-control" step="0.01" min="0">
        </div>
        <div class="col-md-3">
            <label class="form-label">Potongan Pulang Cepat (% per kejadian)</label>
            <input type="number" name="penalty_percent_early_leave"
                   value="{{ old('penalty_percent_early_leave', $settings['penalty_percent_early_leave']->value ?? 1) }}"
                   class="form-control" step="0.01" min="0">
        </div>
        <div class="col-md-3">
            <label class="form-label">Potongan Tidak Absen (% per kejadian)</label>
            <input type="number" name="penalty_percent_missing_attendance"
                   value="{{ old('penalty_percent_missing_attendance', $settings['penalty_percent_missing_attendance']->value ?? 2) }}"
                   class="form-control" step="0.01" min="0">
        </div>
        <div class="col-md-3">
            <label class="form-label">Potongan Alpa (% per hari)</label>
            <input type="number" name="penalty_percent_alpa"
                   value="{{ old('penalty_percent_alpa', $settings['penalty_percent_alpa']->value ?? 5) }}"
                   class="form-control" step="0.01" min="0">
        </div>

        <div class="col-md-3">
            <label class="form-label">Batas Telat Kompensasi (menit)</label>
            <input type="number" name="allowed_late_compensation_minutes"
                   value="{{ old('allowed_late_compensation_minutes', $settings['allowed_late_compensation_minutes']->value ?? 120) }}"
                   class="form-control" min="0">
        </div>
        <div class="col-md-3">
            <label class="form-label">Maksimal Lembur per Hari (menit)</label>
            <input type="number" name="max_overtime_minutes_per_day"
                   value="{{ old('max_overtime_minutes_per_day', $settings['max_overtime_minutes_per_day']->value ?? 240) }}"
                   class="form-control" min="0">
        </div>

        <div class="col-12 mt-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('performance.index') }}" class="btn btn-secondary">Lihat Rekap Performance</a>
        </div>
    </form>
@endsection

