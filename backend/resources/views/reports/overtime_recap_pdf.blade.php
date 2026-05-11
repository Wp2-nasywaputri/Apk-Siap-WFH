<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Lembur Pegawai</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #000000;
            padding: 3px;
        }
        .header-table td {
            border: none;
        }
        .title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td style="width: 25%;">
                <strong>BAWASLU</strong><br>
                KABUPATEN MAJALENGKA
            </td>
            <td>
                <div class="title">
                    REKAP LEMBUR PEGAWAI<br>
                    BULAN {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
                </div>
            </td>
        </tr>
    </table>

    <table style="margin-top: 10px;">
        <thead>
        <tr>
            <th style="width: 10%;">No</th>
            <th style="width: 45%;">Pegawai</th>
            <th style="width: 15%;">Total Lembur (menit)</th>
            <th style="width: 15%;">Total Lembur (jam)</th>
            <th style="width: 15%;">Total Dibayarkan</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rows as $index => $row)
            <tr>
                <td style="text-align: right;">{{ $index + 1 }}</td>
                <td>{{ $row['employee_name'] }}</td>
                <td style="text-align: right;">{{ $row['total_minutes'] }}</td>
                <td style="text-align: right;">{{ $row['total_hours'] }}</td>
                <td style="text-align: right;">{{ number_format((float) ($row['total_pay'] ?? 0), 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data lembur untuk periode ini.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
