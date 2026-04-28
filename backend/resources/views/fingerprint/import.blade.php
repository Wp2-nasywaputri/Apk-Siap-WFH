@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Import Data Fingerprint</h1>

    <form method="post" action="{{ route('fingerprint.import.upload') }}" class="row g-2 mb-3" enctype="multipart/form-data">
        @csrf
        <div class="col-md-5">
            <label class="form-label">File Raw Fingerprint (.csv / .txt)</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <div class="col-md-2 align-self-end">
            <button type="submit" class="btn btn-primary w-100">Import</button>
        </div>
    </form>

    @isset($rows)
        <div class="card">
            <div class="card-body">
                <h2 class="h6 mb-3">Preview Hasil Import</h2>
                @if(isset($skipped) && is_array($skipped) && (($skipped['invalid_rows'] ?? 0) > 0 || ($skipped['unknown_employee_rows'] ?? 0) > 0))
                    <div class="alert alert-warning">
                        @php
                            $invalid = (int) ($skipped['invalid_rows'] ?? 0);
                            $unknownRows = (int) ($skipped['unknown_employee_rows'] ?? 0);
                            $unknownIds = $skipped['unknown_employee_ids'] ?? [];
                        @endphp
                        <div><strong>Ada data yang dilewati saat import.</strong></div>
                        @if($invalid > 0)
                            <div>- Baris tidak valid: {{ $invalid }}</div>
                        @endif
                        @if($unknownRows > 0)
                            <div>- Baris dengan ID pegawai tidak ditemukan: {{ $unknownRows }}</div>
                        @endif
                        @if(is_array($unknownIds) && count($unknownIds) > 0)
                            <div>- ID pegawai tidak ditemukan: {{ collect($unknownIds)->sortKeys()->map(fn($count, $id) => $id . ' (' . $count . 'x)')->implode(', ') }}</div>
                        @endif
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                        <tr>
                            <th>Pegawai</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($rows as $row)
                            <tr>
                                <td>{{ $row['employee_name'] ?? ('ID ' . $row['employee_id']) }}</td>
                                <td>{{ $row['date'] }}</td>
                                <td>{{ $row['check_in'] ? \Carbon\Carbon::parse($row['check_in'])->format('H:i') : '' }}</td>
                                <td>{{ $row['check_out'] ? \Carbon\Carbon::parse($row['check_out'])->format('H:i') : '' }}</td>
                                <td>{{ strtoupper($row['status'] ?? '') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada data yang terbaca dari file.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endisset
@endsection
