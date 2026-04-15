@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Hari Libur</h1>
        <a href="{{ route('holidays.create') }}" class="btn btn-primary btn-sm">Tambah Hari Libur</a>
    </div>

    <form method="get" class="row g-2 mb-3">
        <div class="col-md-2">
            <label class="form-label">Tahun</label>
            <input type="number" name="year" value="{{ request('year', now()->year) }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label">Bulan</label>
            <select name="month" class="form-select">
                <option value="">Semua</option>
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @if((int) request('month') === $m) selected @endif>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-md-2 align-self-end">
            <button type="submit" class="btn btn-outline-secondary btn-sm">Filter</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            @php
                $dayNamesId = [
                    1 => 'Senin',
                    2 => 'Selasa',
                    3 => 'Rabu',
                    4 => 'Kamis',
                    5 => 'Jumat',
                    6 => 'Sabtu',
                    7 => 'Minggu',
                ];

                $typeLabels = [
                    'national' => 'Libur Nasional',
                    'collective_leave' => 'Cuti Bersama',
                    'local' => 'Libur Internal',
                ];
            @endphp

            <table class="table table-striped mb-0 align-middle">
                <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Hari</th>
                    <th>Keterangan</th>
                    <th>Jenis</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($holidays as $holiday)
                    <tr>
                        <td>{{ $holiday->date->format('d-m-Y') }}</td>
                        <td>{{ $dayNamesId[$holiday->date->dayOfWeekIso] ?? $holiday->date->format('l') }}</td>
                        <td>{{ $holiday->description }}</td>
                        <td>{{ $typeLabels[$holiday->type] ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('holidays.edit', $holiday) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('holidays.destroy', $holiday) }}" method="post" class="d-inline"
                                  onsubmit="return confirm('Hapus hari libur ini?');">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center p-4">Belum ada hari libur.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $holidays->links() }}
        </div>
    </div>
@endsection
