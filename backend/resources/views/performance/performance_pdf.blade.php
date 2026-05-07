<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Performance & Tukin</title>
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
        .text-center { text-align: center; }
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
                REKAP PERFORMANCE & TUKIN (ASN)<br>
                BULAN {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
            </div>
        </td>
    </tr>
</table>

<table style="margin-top: 8px;">
    <thead>
    <tr>
        <th style="width: 20%;">Pegawai</th>
        <th style="width: 5%;">TL1</th>
        <th style="width: 5%;">TL2</th>
        <th style="width: 5%;">TL3</th>
        <th style="width: 7%;">Jml Telat</th>
        <th style="width: 7%;">Pot. (%)</th>
        <th style="width: 5%;">Izin</th>
        <th style="width: 5%;">Cuti</th>
        <th style="width: 7%;">DL</th>
        <th style="width: 7%;">Izin MT</th>
        <th style="width: 7%;">Izin PC</th>
        <th style="width: 5%;">Sakit</th>
        <th style="width: 6%;">Tgs Belajar</th>
        <th style="width: 5%;">Alpa</th>
        <th style="width: 7%;">Lembur</th>
    </tr>
    </thead>
    <tbody>
    @forelse($results as $row)
        @php $employee = $employees[$row['employee_id']] ?? null; @endphp
        <tr>
            <td>{{ $employee?->name ?? ($row['employee_name'] ?? '-') }}</td>
            <td class="text-right">{{ $row['tl1_count'] ?? 0 }}</td>
            <td class="text-right">{{ $row['tl2_count'] ?? 0 }}</td>
            <td class="text-right">{{ $row['tl3_count'] ?? ($row['late_count'] ?? 0) }}</td>
            <td class="text-right">{{ $row['total_late_minutes'] ?? 0 }}</td>
            <td class="text-right">{{ number_format((float) ($row['penalty_percent_total'] ?? 0), 2) }}</td>
            <td class="text-right">{{ $row['izin_days'] ?? 0 }}</td>
            <td class="text-right">{{ $row['cuti_days'] ?? 0 }}</td>
            <td class="text-right">{{ $row['dinas_luar_days'] ?? 0 }}</td>
            <td class="text-right">{{ $row['izin_masuk_terlambat_days'] ?? 0 }}</td>
            <td class="text-right">{{ $row['izin_pulang_cepat_days'] ?? 0 }}</td>
            <td class="text-right">{{ $row['sakit_days'] ?? 0 }}</td>
            <td class="text-right">{{ $row['tugas_belajar_days'] ?? 0 }}</td>
            <td class="text-right">{{ $row['alpa_count'] ?? 0 }}</td>
            <td class="text-right">{{ $row['total_overtime_minutes'] ?? 0 }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="15" class="text-center">Tidak ada data.</td>
        </tr>
    @endforelse
    </tbody>
</table>
</body>
</html>
