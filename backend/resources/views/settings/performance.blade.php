@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Pengaturan Potongan Tukin</h1>

    <form method="post" action="{{ route('settings.performance.update') }}" class="row g-3">
        @csrf

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h2 class="h6 mb-3">Keterlambatan ASN (TL1/TL2/TL3)</h2>

                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">TL1 Mulai</label>
                            <input type="time" name="asn_tl1_start"
                                   value="{{ old('asn_tl1_start', $settings['asn_tl1_start']->value ?? '08:31') }}"
                                   class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">TL1 Selesai</label>
                            <input type="time" name="asn_tl1_end"
                                   value="{{ old('asn_tl1_end', $settings['asn_tl1_end']->value ?? '09:00') }}"
                                   class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Potongan TL1 (%)</label>
                            <input type="number" name="asn_tl1_percent"
                                   value="{{ old('asn_tl1_percent', $settings['asn_tl1_percent']->value ?? 0.5) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">TL2 Mulai</label>
                            <input type="time" name="asn_tl2_start"
                                   value="{{ old('asn_tl2_start', $settings['asn_tl2_start']->value ?? '09:01') }}"
                                   class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">TL2 Selesai</label>
                            <input type="time" name="asn_tl2_end"
                                   value="{{ old('asn_tl2_end', $settings['asn_tl2_end']->value ?? '09:30') }}"
                                   class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Potongan TL2 (%)</label>
                            <input type="number" name="asn_tl2_percent"
                                   value="{{ old('asn_tl2_percent', $settings['asn_tl2_percent']->value ?? 1.25) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">TL3 Mulai</label>
                            <input type="time" name="asn_tl3_start"
                                   value="{{ old('asn_tl3_start', $settings['asn_tl3_start']->value ?? '09:31') }}"
                                   class="form-control" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Potongan TL3 (%)</label>
                            <input type="number" name="asn_tl3_percent"
                                   value="{{ old('asn_tl3_percent', $settings['asn_tl3_percent']->value ?? 2.5) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <div class="text-muted" style="font-size: 0.9rem;">
                                TL1/TL2 dapat diganti dengan penambahan jam kerja (kuota jam kerja terpenuhi). TL3 tidak bisa diganti.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h2 class="h6 mb-3">Pulang Cepat Tanpa Izin</h2>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Batas 1 (menit)</label>
                            <input type="number" name="early_leave_threshold_1_minutes"
                                   value="{{ old('early_leave_threshold_1_minutes', $settings['early_leave_threshold_1_minutes']->value ?? 30) }}"
                                   class="form-control" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Batas 2 (menit)</label>
                            <input type="number" name="early_leave_threshold_2_minutes"
                                   value="{{ old('early_leave_threshold_2_minutes', $settings['early_leave_threshold_2_minutes']->value ?? 60) }}"
                                   class="form-control" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Potongan 1 (%)</label>
                            <input type="number" name="early_leave_percent_1"
                                   value="{{ old('early_leave_percent_1', $settings['early_leave_percent_1']->value ?? 0.5) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Potongan 2 (%)</label>
                            <input type="number" name="early_leave_percent_2"
                                   value="{{ old('early_leave_percent_2', $settings['early_leave_percent_2']->value ?? 1.25) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Potongan 3 (%)</label>
                            <input type="number" name="early_leave_percent_3"
                                   value="{{ old('early_leave_percent_3', $settings['early_leave_percent_3']->value ?? 2.5) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h2 class="h6 mb-3">Tidak Absen & Alpa</h2>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Potongan Lupa Absen (%)</label>
                            <input type="number" name="missing_attendance_percent"
                                   value="{{ old('missing_attendance_percent', $settings['missing_attendance_percent']->value ?? 2.5) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Potongan Alpa (%)</label>
                            <input type="number" name="alpa_percent"
                                   value="{{ old('alpa_percent', $settings['alpa_percent']->value ?? 5) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="text-muted" style="font-size: 0.9rem;">
                                Lupa absen masuk dan/atau pulang dikenai potongan yang sama. Alpa dihitung jika mangkir atau tidak ada data absensi tanpa koreksi.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h2 class="h6 mb-3">Sakit & Cuti</h2>
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Sakit Bebas (hari)</label>
                            <input type="number" name="sick_free_days"
                                   value="{{ old('sick_free_days', $settings['sick_free_days']->value ?? 7) }}"
                                   class="form-control" min="0" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Hari 8-15 (%)</label>
                            <input type="number" name="sick_percent_day_8_15"
                                   value="{{ old('sick_percent_day_8_15', $settings['sick_percent_day_8_15']->value ?? 10) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Hari 16-30 (%)</label>
                            <input type="number" name="sick_percent_day_16_30"
                                   value="{{ old('sick_percent_day_16_30', $settings['sick_percent_day_16_30']->value ?? 15) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&gt; 30 hari (%)</label>
                            <input type="number" name="sick_percent_over_30"
                                   value="{{ old('sick_percent_over_30', $settings['sick_percent_over_30']->value ?? 50) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tambah per 5 hari (%)</label>
                            <input type="number" name="sick_extra_percent_per_5_days_after_30"
                                   value="{{ old('sick_extra_percent_per_5_days_after_30', $settings['sick_extra_percent_per_5_days_after_30']->value ?? 1.5) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Cuti LTN (%)</label>
                            <input type="number" name="cuti_ltn_percent"
                                   value="{{ old('cuti_ltn_percent', $settings['cuti_ltn_percent']->value ?? 100) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-12">
                            <div class="text-muted" style="font-size: 0.9rem;">
                                Sakit karena keguguran tidak dikenai potongan. Cuti biasa tidak dikenai potongan. Cuti di luar tanggungan negara mengikuti persentase di atas.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h2 class="h6 mb-3">Lain-lain</h2>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Maksimal Lembur per Hari (menit)</label>
                            <input type="number" name="max_overtime_minutes_per_day"
                                   value="{{ old('max_overtime_minutes_per_day', $settings['max_overtime_minutes_per_day']->value ?? 240) }}"
                                   class="form-control" min="0" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('performance.index') }}" class="btn btn-secondary">Lihat Rekap Performance</a>
        </div>
    </form>
@endsection
