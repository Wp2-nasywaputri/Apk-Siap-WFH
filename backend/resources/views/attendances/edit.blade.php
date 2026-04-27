@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Edit Absensi</h1>

    <form method="post" action="{{ route('attendances.update', $attendance) }}" class="card" enctype="multipart/form-data">
        @csrf
        @method('put')

        <div class="card-body row g-3">
            <div class="col-md-4">
                <label class="form-label">Pegawai</label>
                <input type="text" class="form-control" value="{{ optional($attendance->employee)->name }}" disabled>
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control"
                       value="{{ old('date', optional($attendance->date)->toDateString()) }}">
                @error('date')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-2">
                <label class="form-label">Jam Masuk</label>
                <input type="time" name="check_in_time" class="form-control"
                       value="{{ old('check_in_time', optional($attendance->check_in)->format('H:i')) }}">
                @error('check_in_time')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-2">
                <label class="form-label">Jam Pulang</label>
                <input type="time" name="check_out_time" class="form-control"
                       value="{{ old('check_out_time', optional($attendance->check_out)->format('H:i')) }}">
                @error('check_out_time')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    @php
                        $currentStatus = old('status', $attendance->status);
                    @endphp
                    <option value="present" @if($currentStatus === 'present') selected @endif>Hadir</option>
                    <option value="late" @if($currentStatus === 'late') selected @endif>Terlambat</option>
                    <option value="absent" @if($currentStatus === 'absent') selected @endif>Alpa</option>
                </select>
                @error('status')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-9">
                <label class="form-label">Catatan Admin</label>
                <textarea name="admin_notes" class="form-control" rows="2">{{ old('admin_notes', $attendance->admin_notes) }}</textarea>
                @error('admin_notes')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label">Status Koreksi</label>
                @php
                    $status_koreksi = old('correction_status', $attendance->correction_status);
                @endphp
                <select name="correction_status" class="form-select">
                    <option value="" @if($status_koreksi === null || $status_koreksi === '') selected @endif>-</option>
                    <option value="pending" @if($status_koreksi === 'pending') selected @endif>Pending</option>
                    <option value="verified" @if($status_koreksi === 'verified') selected @endif>Terverifikasi (CCTV/Manual)</option>
                    <option value="rejected" @if($status_koreksi === 'rejected') selected @endif>Ditolak</option>
                </select>
                @error('correction_status')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Alasan Koreksi (CCTV / Verifikasi Manual)</label>
                <input type="text" name="correction_reason" class="form-control" list="correctionReasons"
                       value="{{ old('correction_reason', $attendance->correction_reason) }}" maxlength="255" placeholder="Pilih atau ketik alasan koreksi">
                <datalist id="correctionReasons">
                    <option value="Absen Manual Pengguna IOS">
                    <option value="Terverifikasi via CCTV">
                    <option value="Lupa Absen Masuk">
                    <option value="Lupa Absen Pulang">
                    <option value="Kendala Aplikasi/HP">
                </datalist>
                @error('correction_reason')
                <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="correction_verified" id="correction_verified" value="1" {{ old('correction_verified', $attendance->correction_verified) ? 'checked' : '' }}>
                    <label class="form-check-label" for="correction_verified">
                        Koreksi Terverifikasi
                    </label>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label">Foto Selfie Masuk</label>
                @php
                    $notes = $attendance->notes;
                    $looksLikePath = is_string($notes) && \Illuminate\Support\Str::contains($notes, '/');
                @endphp
                @if($looksLikePath)
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ asset('storage/' . $notes) }}" target="_blank">
                            @php $ext = strtolower(pathinfo($notes, PATHINFO_EXTENSION)); @endphp
                            @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                                <img src="{{ asset('storage/' . $notes) }}" alt="Foto Masuk"
                                     style="max-width: 150px; max-height: 150px; object-fit: cover;" class="img-thumbnail">
                            @else
                                Lihat Lampiran ({{ strtoupper($ext) }})
                            @endif
                        </a>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="remove_selfie_in" name="remove_selfie_in" value="1">
                        <label class="form-check-label" for="remove_selfie_in">Hapus foto masuk</label>
                    </div>
                @else
                    <div class="text-muted small">Tidak ada foto masuk</div>
                @endif
                <div class="mt-2">
                    <input type="file" name="selfie_in" class="form-control" accept="image/*">
                    @error('selfie_in')
                    <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                @if($attendance->address)
                    <div class="mt-1 small text-primary"><i class="bi bi-geo-alt"></i> {{ $attendance->address }}</div>
                    <div class="text-muted x-small">{{ $attendance->latitude }}, {{ $attendance->longitude }}</div>
                @endif
            </div>

            <div class="col-md-6">
                <label class="form-label">Foto Selfie Pulang</label>
                @php
                    $selfieOut = $attendance->selfie_path_out;
                @endphp
                @if($selfieOut)
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ asset('storage/' . $selfieOut) }}" target="_blank">
                            <img src="{{ asset('storage/' . $selfieOut) }}" alt="Foto Pulang"
                                 style="max-width: 150px; max-height: 150px; object-fit: cover;" class="img-thumbnail">
                        </a>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="remove_selfie_out" name="remove_selfie_out" value="1">
                        <label class="form-check-label" for="remove_selfie_out">Hapus foto pulang</label>
                    </div>
                @else
                    <div class="text-muted small">Tidak ada foto pulang</div>
                @endif
                <div class="mt-2">
                    <input type="file" name="selfie_out" class="form-control" accept="image/*">
                    @error('selfie_out')
                    <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                @if($attendance->address_out)
                    <div class="mt-1 small text-primary"><i class="bi bi-geo-alt"></i> {{ $attendance->address_out }}</div>
                    <div class="text-muted x-small">{{ $attendance->latitude_out }}, {{ $attendance->longitude_out }}</div>
                @endif
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('attendances.index') }}" class="btn btn-outline-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
@endsection
