<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Pegawai</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { font-size: 14px; text-align: center; margin-bottom: 6px; }
        h2 { font-size: 12px; margin-top: 12px; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        th, td { border: 1px solid #000; padding: 3px; }
        th { background: #f0f0f0; }
        .no-border td { border: none; }
    </style>
</head>
<body>
<h1>DATA PEGAWAI</h1>

<h2>A. Data Induk</h2>

@php
    $photoPath = $employee->photo_path ? public_path('storage/' . $employee->photo_path) : null;
    $hasPhoto = $photoPath && file_exists($photoPath);
@endphp

<table class="no-border">
    <tr>
        <td style="width: 70%; padding-right: 10px;">
            <table class="no-border" style="width: 100%;">
                <tr>
                    <td style="width: 20%;">Nama</td>
                    <td style="width: 30%;">: {{ $employee->name }}</td>
                    <td style="width: 20%;">NIP</td>
                    <td style="width: 30%;">: {{ $employee->nip }}</td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>: {{ $employee->nik }}</td>
                    <td>Jenis Pegawai</td>
                    <td>: {{ optional($employee->type)->name }}</td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>: {{ $employee->position }}</td>
                    <td>Golongan</td>
                    <td>: {{ $employee->golongan }}</td>
                </tr>
                <tr>
                    <td>Unit Kerja</td>
                    <td>: {{ $employee->work_unit }}</td>
                    <td>Status</td>
                    <td>: {{ $employee->status === 'active' ? 'Aktif' : 'Nonaktif' }}</td>
                </tr>
                <tr>
                    <td>Tempat, Tgl Lahir</td>
                    <td>: {{ $employee->place_of_birth }}@if($employee->date_of_birth), {{ $employee->date_of_birth->format('d-m-Y') }}@endif</td>
                    <td>Jenis Kelamin</td>
                    <td>: {{ $employee->gender }}</td>
                </tr>
                <tr>
                    <td>Agama</td>
                    <td>: {{ $employee->religion }}</td>
                    <td>Status Perkawinan</td>
                    <td>: {{ $employee->marital_status }}</td>
                </tr>
                <tr>
                    <td>No. HP</td>
                    <td>: {{ $employee->phone }}</td>
                    <td>Email</td>
                    <td>: {{ $employee->email }}</td>
                </tr>
                <tr>
                    <td>Tipe ASN</td>
                    <td>: {{ $employee->tipe_asn }}</td>
                    <td>TMT (PNS/CPNS)</td>
                    <td>: {{ optional($employee->join_date)->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <td>Kontrak PPPK</td>
                    <td colspan="3">
                        :
                        @if($employee->contract_start_date || $employee->contract_end_date)
                            {{ optional($employee->contract_start_date)->format('d-m-Y') }}
                            s/d {{ optional($employee->contract_end_date)->format('d-m-Y') }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Pendidikan Terakhir</td>
                    <td>: {{ $employee->last_education }}</td>
                    <td>Pendidikan Saat Ini</td>
                    <td>: {{ $employee->current_education }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td colspan="3">: {{ $employee->address }}</td>
                </tr>
            </table>
        </td>
        <td style="width: 30%; vertical-align: top; text-align: right;">
            @if($hasPhoto)
                <img src="{{ $photoPath }}" alt="Foto Pegawai" style="max-width: 90px; max-height: 120px; border: 1px solid #000;">
            @endif
        </td>
    </tr>
</table>

<h2>B. Riwayat Pendidikan</h2>
<table>
    <thead>
    <tr>
        <th>Jenjang</th>
        <th>Institusi</th>
        <th>Jurusan</th>
        <th>Th. Masuk</th>
        <th>Th. Lulus</th>
        <th>IPK</th>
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
        </tr>
    @empty
        <tr><td colspan="6" style="text-align: center;">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>

<h2>C. Riwayat Jabatan</h2>
<table>
    <thead>
    <tr>
        <th>Jabatan</th>
        <th>Unit Kerja</th>
        <th>Tanggal Mulai</th>
        <th>Tanggal Selesai</th>
        <th>No. SK</th>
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
        </tr>
    @empty
        <tr><td colspan="5" style="text-align: center;">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>

<h2>D. Riwayat Pangkat</h2>
<table>
    <thead>
    <tr>
        <th>Pangkat</th>
        <th>Golongan</th>
        <th>Tanggal Berlaku</th>
        <th>No. SK</th>
    </tr>
    </thead>
    <tbody>
    @forelse($employee->rankHistories as $item)
        <tr>
            <td>{{ $item->rank }}</td>
            <td>{{ $item->grade }}</td>
            <td>{{ optional($item->effective_date)->format('d-m-Y') }}</td>
            <td>{{ $item->decree_number }}</td>
        </tr>
    @empty
        <tr><td colspan="4" style="text-align: center;">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>

<h2>E. Riwayat Penempatan</h2>
<table>
    <thead>
    <tr>
        <th>Unit Kerja</th>
        <th>Jabatan</th>
        <th>Tanggal Mulai</th>
        <th>Tanggal Selesai</th>
        <th>Keterangan</th>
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
        </tr>
    @empty
        <tr><td colspan="5" style="text-align: center;">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>

<h2>F. Riwayat Diklat / Pelatihan</h2>
<table>
    <thead>
    <tr>
        <th>Nama Diklat</th>
        <th>Penyelenggara</th>
        <th>Tanggal Mulai</th>
        <th>Tanggal Selesai</th>
    </tr>
    </thead>
    <tbody>
    @forelse($employee->trainingHistories as $item)
        <tr>
            <td>{{ $item->training_name }}</td>
            <td>{{ $item->organizer }}</td>
            <td>{{ optional($item->start_date)->format('d-m-Y') }}</td>
            <td>{{ optional($item->end_date)->format('d-m-Y') }}</td>
        </tr>
    @empty
        <tr><td colspan="4" style="text-align: center;">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>

</body>
</html>
