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
                            <label class="form-label">TL1 Mulai (menit)</label>
                            <input type="number" name="tl1_start_minutes"
                                   value="{{ old('tl1_start_minutes', $settings['tl1_start_minutes']->value ?? 1) }}"
                                   class="form-control" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">TL1 Selesai (menit)</label>
                            <input type="number" name="tl1_end_minutes"
                                   value="{{ old('tl1_end_minutes', $settings['tl1_end_minutes']->value ?? 30) }}"
                                   class="form-control" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Potongan TL1 (%)</label>
                            <input type="number" name="tl1_penalty_percent"
                                   value="{{ old('tl1_penalty_percent', $settings['tl1_penalty_percent']->value ?? 0.5) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">TL2 Mulai (menit)</label>
                            <input type="number" name="tl2_start_minutes"
                                   value="{{ old('tl2_start_minutes', $settings['tl2_start_minutes']->value ?? 31) }}"
                                   class="form-control" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">TL2 Selesai (menit)</label>
                            <input type="number" name="tl2_end_minutes"
                                   value="{{ old('tl2_end_minutes', $settings['tl2_end_minutes']->value ?? 120) }}"
                                   class="form-control" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Potongan TL2 (%)</label>
                            <input type="number" name="tl2_penalty_percent"
                                   value="{{ old('tl2_penalty_percent', $settings['tl2_penalty_percent']->value ?? 1.25) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">TL3 Mulai (menit)</label>
                            <input type="number" name="tl3_start_minutes"
                                   value="{{ old('tl3_start_minutes', $settings['tl3_start_minutes']->value ?? 121) }}"
                                   class="form-control" min="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Potongan TL3 (%)</label>
                            <input type="number" name="tl3_penalty_percent"
                                   value="{{ old('tl3_penalty_percent', $settings['tl3_penalty_percent']->value ?? 2.5) }}"
                                   class="form-control" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <div class="text-muted" style="font-size: 0.9rem;">
                                Klasifikasi berbasis kekurangan durasi menit kerja terhadap Shift: TL1 1-30 menit, TL2 31-120 menit, TL3 >=121 menit.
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
                                Tidak Absen Masuk dan/atau Pulang Tanpa Koreksi dikenai potongan yang sama. Alpa dihitung jika mangkir atau tidak ada data absensi tanpa koreksi.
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
                                   value="{{ old('max_overtime_minutes_per_day', optional($settings->get('max_overtime_minutes_per_day'))->value ?? 180) }}"
                                   class="form-control" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Maksimal Hari Lembur per Tahun</label>
                            <input type="number" name="max_overtime_days_per_year"
                                   value="{{ old('max_overtime_days_per_year', optional($settings->get('max_overtime_days_per_year'))->value ?? 18) }}"
                                   class="form-control" min="0" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h2 class="h6 mb-3">Pengaturan Potongan Uang Makan</h2>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="meal-settings-table">
                            <thead>
                                <tr>
                                    <th>Tipe ASN</th>
                                    <th>Golongan</th>
                                    @if(($hasOvertimeHourlyAmountColumn ?? false))
                                        <th>Uang Lembur / jam (Rp)</th>
                                    @endif
                                    <th>Uang Makan / hari (Rp)</th>
                                    <th>Status Absen yang Dipotong</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $attendanceStatuses = [
                                        'DL' => 'Dinas Luar',
                                        'SAKIT' => 'Sakit',
                                        'IZIN' => 'Izin',
                                        'CUTI' => 'Cuti',
                                        'ALPA' => 'Alpa',
                                        'TIDAK ABSEN MASUK' => 'Tidak Absen Masuk Tanpa Koreksi',
                                        'TIDAK ABSEN PULANG' => 'Tidak Absen Pulang Tanpa Koreksi',
                                        'TBL' => 'TBL (Tugas Belajar)'
                                    ];
                                    $mealSettings = $mealSettings ?? collect([]);
                                @endphp
                                @forelse($mealSettings as $index => $ms)
                                    <tr>
                                        <td>
                                            <select name="meal_settings[{{ $index }}][tipe_asn]" class="form-select">
                                                <option value="PNS" @selected($ms->tipe_asn === 'PNS')>PNS</option>
                                                <option value="PPPK" @selected($ms->tipe_asn === 'PPPK')>PPPK</option>
                                                <option value="NON ASN" @selected($ms->tipe_asn === 'NON ASN')>NON ASN</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="meal_settings[{{ $index }}][golongan]" value="{{ $ms->golongan }}" class="form-control" placeholder="Contoh: III atau IX">
                                        </td>
                                        @if(($hasOvertimeHourlyAmountColumn ?? false))
                                            <td>
                                                <input type="number" name="meal_settings[{{ $index }}][overtime_hourly_amount]" value="{{ $ms->overtime_hourly_amount ?? 0 }}" class="form-control" min="0">
                                            </td>
                                        @endif
                                        <td>
                                            <input type="number" name="meal_settings[{{ $index }}][amount]" value="{{ $ms->amount }}" class="form-control" min="0">
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach($attendanceStatuses as $statusValue => $statusLabel)
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="meal_settings[{{ $index }}][deductible_statuses][]" 
                                                               value="{{ $statusValue }}" 
                                                               id="ms_{{ $index }}_{{ $statusValue }}"
                                                               @checked(in_array($statusValue, $ms->deductible_statuses ?? []))>
                                                        <label class="form-check-label small" for="ms_{{ $index }}_{{ $statusValue }}">
                                                            {{ $statusLabel }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-danger remove-meal-row">Hapus</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="empty-meal-row">
                                        <td colspan="{{ ($hasOvertimeHourlyAmountColumn ?? false) ? 6 : 5 }}" class="text-center text-muted">Belum ada pengaturan potongan uang makan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <button type="button" id="add-meal-row" class="btn btn-sm btn-success">Tambah Aturan Baru</button>
                </div>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('performance.index') }}" class="btn btn-secondary">Lihat Rekap Performance</a>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const table = document.getElementById('meal-settings-table').getElementsByTagName('tbody')[0];
            const addButton = document.getElementById('add-meal-row');
            let rowCount = {{ count($mealSettings ?? []) }};

            addButton.addEventListener('click', function() {
                const emptyRow = document.getElementById('empty-meal-row');
                if (emptyRow) emptyRow.remove();

                const showOvertime = @json((bool) ($hasOvertimeHourlyAmountColumn ?? false));

                const newRow = table.insertRow();
                newRow.innerHTML = `
                    <td>
                        <select name="meal_settings[${rowCount}][tipe_asn]" class="form-select">
                            <option value="PNS">PNS</option>
                            <option value="PPPK">PPPK</option>
                            <option value="NON ASN">NON ASN</option>
                        </select>
                    </td>
                    <td>
                        <input type="text" name="meal_settings[${rowCount}][golongan]" class="form-control" placeholder="Contoh: III atau IX">
                    </td>
                    ${showOvertime ? `
                    <td>
                        <input type="number" name="meal_settings[${rowCount}][overtime_hourly_amount]" class="form-control" min="0" value="0">
                    </td>` : ``}
                    <td>
                        <input type="number" name="meal_settings[${rowCount}][amount]" class="form-control" min="0" value="0">
                    </td>
                    <td>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($attendanceStatuses as $statusValue => $statusLabel)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           name="meal_settings[${rowCount}][deductible_statuses][]" 
                                           value="{{ $statusValue }}" 
                                           id="ms_${rowCount}_{{ $statusValue }}">
                                    <label class="form-check-label small" for="ms_${rowCount}_{{ $statusValue }}">
                                        {{ $statusLabel }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-danger remove-meal-row">Hapus</button>
                    </td>
                `;
                rowCount++;
            });

            table.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-meal-row')) {
                    e.target.closest('tr').remove();
                    if (table.rows.length === 0) {
                        const emptyRow = table.insertRow();
                        emptyRow.id = 'empty-meal-row';
                        emptyRow.innerHTML = '<td colspan="{{ ($hasOvertimeHourlyAmountColumn ?? false) ? 6 : 5 }}" class="text-center text-muted">Belum ada pengaturan potongan uang makan.</td>';
                    }
                }
            });
        });
    </script>
@endsection
