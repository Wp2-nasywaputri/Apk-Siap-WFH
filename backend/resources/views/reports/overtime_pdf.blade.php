<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Lembur Pegawai</title>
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
                    LAPORAN LEMBUR PEGAWAI<br>
                    BULAN {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
                </div>
            </td>
        </tr>
    </table>

    <table style="margin-top: 10px; margin-bottom: 10px;">
        <tr>
            <td style="width: 80px;">NAMA</td>
            <td>: {{ $employee->name }}</td>
        </tr>
    </table>

    <table>
        <thead>
        <tr>
            <th style="width: 15%;">Tanggal</th>
            <th style="width: 20%;">Hari</th>
            <th style="width: 15%;">Mulai</th>
            <th style="width: 15%;">Selesai</th>
            <th style="width: 15%;">Durasi (menit)</th>
            <th style="width: 15%;">Durasi (jam)</th>
            <th style="width: 15%;">Uang Lembur</th>
            <th style="width: 15%;">Uang Makan</th>
            <th style="width: 15%;">Total</th>
            <th style="width: 20%;">No. Surat Tugas</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rows as $row)
            <tr>
                <td>{{ $row['date'] }}</td>
                <td>{{ $row['day_name'] }}</td>
                <td>{{ $row['start'] }}</td>
                <td>{{ $row['end'] }}</td>
                <td style="text-align: right;">{{ $row['minutes'] }}</td>
                <td style="text-align: right;">{{ $row['hours'] }}</td>
                <td style="text-align: right;">{{ number_format((float) ($row['overtime_pay'] ?? 0), 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format((float) ($row['meal_pay'] ?? 0), 0, ',', '.') }}</td>
                <td style="text-align: right;">{{ number_format((float) ($row['total_pay'] ?? 0), 0, ',', '.') }}</td>
                <td>{{ $row['letter_number'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" style="text-align: center;">Tidak ada data lembur.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <p style="margin-top: 10px;">
        <strong>Total Lembur:</strong>
        {{ $totalMinutes }} menit ({{ round($totalMinutes / 60, 2) }} jam)
    </p>
    <p style="margin-top: 6px;">
        <strong>Total Dibayarkan:</strong>
        Rp {{ number_format((float) ($totalPay ?? 0), 0, ',', '.') }}
    </p>
</body>
</html>
