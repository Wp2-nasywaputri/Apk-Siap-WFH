<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Lembur Semua Pegawai (Detail)</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 9px;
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
            margin-bottom: 8px;
        }
        .text-right { text-align: right; }
        .total-row td {
            font-weight: bold;
            background: #f2f2f2;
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
                LAPORAN LEMBUR SEMUA PEGAWAI (DETAIL)<br>
                BULAN {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
            </div>
        </td>
    </tr>
</table>

<table style="margin-top: 8px;">
    <thead>
    <tr>
        <th style="width: 4%;">No</th>
        <th style="width: 22%;">Pegawai</th>
        <th style="width: 9%;">Tanggal</th>
        <th style="width: 11%;">Hari</th>
        <th style="width: 7%;">Mulai</th>
        <th style="width: 7%;">Selesai</th>
        <th style="width: 10%;">Durasi (menit)</th>
        <th style="width: 10%;">Durasi (jam)</th>
        <th style="width: 10%;">Uang Lembur</th>
        <th style="width: 10%;">Uang Makan</th>
        <th style="width: 10%;">Total</th>
        <th style="width: 20%;">No. Surat Tugas</th>
    </tr>
    </thead>
    <tbody>
    @php $no = 1; @endphp
    @forelse($rows as $row)
        @if(($row['letter_number'] ?? '') === 'TOTAL' && ($row['date'] ?? '') === '')
            <tr class="total-row">
                <td colspan="6" class="text-right">Total {{ $row['employee_name'] }}</td>
                <td class="text-right">{{ $row['minutes'] }}</td>
                <td class="text-right">{{ $row['hours'] }}</td>
                <td class="text-right">-</td>
                <td class="text-right">-</td>
                <td class="text-right">{{ number_format((float) ($row['total_pay'] ?? 0), 0, ',', '.') }}</td>
                <td></td>
            </tr>
        @else
            <tr>
                <td class="text-right">{{ $no++ }}</td>
                <td>{{ $row['employee_name'] }}</td>
                <td>{{ $row['date'] }}</td>
                <td>{{ $row['day_name'] }}</td>
                <td>{{ $row['start'] }}</td>
                <td>{{ $row['end'] }}</td>
                <td class="text-right">{{ $row['minutes'] }}</td>
                <td class="text-right">{{ $row['hours'] }}</td>
                <td class="text-right">{{ number_format((float) ($row['overtime_pay'] ?? 0), 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format((float) ($row['meal_pay'] ?? 0), 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format((float) ($row['total_pay'] ?? 0), 0, ',', '.') }}</td>
                <td>{{ $row['letter_number'] }}</td>
            </tr>
        @endif
    @empty
        <tr>
            <td colspan="12" style="text-align: center;">Tidak ada data lembur untuk periode ini.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<p style="margin-top: 10px;">
    <strong>Total Lembur Semua Pegawai:</strong>
    {{ $totalMinutes }} menit ({{ round($totalMinutes / 60, 2) }} jam)
</p>
<p style="margin-top: 6px;">
    <strong>Total Dibayarkan Semua Pegawai:</strong>
    Rp {{ number_format((float) ($totalPay ?? 0), 0, ',', '.') }}
</p>
</body>
</html>
