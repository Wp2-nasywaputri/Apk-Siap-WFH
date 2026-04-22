<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap WFH Bulanan</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 9px; margin: 0; padding: 0; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #000; padding-bottom: 8px; }
        .logo { height: 50px; }
        .title { font-size: 12px; font-weight: bold; margin-top: 3px; }
        .subtitle { font-size: 10px; margin-top: 1px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 4px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 25px; }
        .signature-box { float: right; width: 220px; text-align: center; }
        .clearfix { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        @php
            $logoPath = public_path('assets/logo/logo-bawaslu.png');
            if (!file_exists($logoPath)) { $logoPath = base_path('../logo bawaslu majalengka.png'); }
        @endphp
        @if(file_exists($logoPath))
            <img src="{{ $logoPath }}" class="logo" alt="Logo">
        @endif
        <div class="title">REKAP PRESENSI WFH BULANAN</div>
        <div class="subtitle">BAWASLU KABUPATEN MAJALENGKA</div>
        <div class="subtitle">Bulan: {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">NO</th>
                <th>NAMA PEGAWAI</th>
                <th>NIP/NIK</th>
                <th style="width: 60px;">TOTAL HARI KERJA</th>
                <th style="width: 60px;">TOTAL WFH</th>
                <th style="width: 60px;">HADIR (WFH)</th>
                <th style="width: 60px;">ALPA (WFH)</th>
                <th style="width: 60px;">KETAATAN (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['identifier'] }}</td>
                    <td class="text-center">{{ $row['total_workdays'] }}</td>
                    <td class="text-center">{{ $row['total_wfh_days'] }}</td>
                    <td class="text-center">{{ $row['wfh_present'] }}</td>
                    <td class="text-center">{{ $row['wfh_absent'] }}</td>
                    <td class="text-center">{{ number_format($row['obedience_rate'], 1) }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            Majalengka, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
            Kepala Sekretariat,<br><br><br><br><br>
            <strong>(................................................)</strong>
        </div>
        <div class="clearfix"></div>
    </div>
</body>
</html>
