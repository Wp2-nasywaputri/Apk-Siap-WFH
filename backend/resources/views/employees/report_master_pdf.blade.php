<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Induk Pegawai</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { font-size: 14px; text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 3px; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
<h1>DATA INDUK PEGAWAI</h1>
<table>
    <thead>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIP</th>
        <th>NIK</th>
        <th>Jenis Pegawai</th>
        <th>Golongan</th>
        <th>Jabatan</th>
        <th>Unit Kerja</th>
        <th>Status</th>
        <th>Tanggal Masuk</th>
    </tr>
    </thead>
    <tbody>
    @foreach($employees as $index => $employee)
        <tr>
            <td style="text-align: center;">{{ $index + 1 }}</td>
            <td>{{ $employee->name }}</td>
            <td>{{ $employee->nip }}</td>
            <td>{{ $employee->nik }}</td>
            <td>{{ optional($employee->type)->name }}</td>
            <td>{{ $employee->golongan }}</td>
            <td>{{ $employee->position }}</td>
            <td>{{ $employee->work_unit }}</td>
            <td>{{ $employee->status === 'active' ? 'Aktif' : 'Nonaktif' }}</td>
            <td>{{ optional($employee->join_date)->format('d-m-Y') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>

