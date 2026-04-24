<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi Harian</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; margin: 0; padding: 0; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .logo { height: 60px; }
        .title { font-size: 14px; font-weight: bold; margin-top: 5px; }
        .subtitle { font-size: 11px; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 30px; }
        .signature-box { float: right; width: 250px; text-align: center; }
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
        <div class="title">REKAP ABSENSI HARIAN PEGAWAI</div>
        <div class="subtitle">BAWASLU KABUPATEN MAJALENGKA</div>
        <div class="subtitle">Tanggal: {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">NO</th>
                <th>NAMA PEGAWAI</th>
                <th>JABATAN</th>
                <th style="width: 60px;">MASUK</th>
                <th style="width: 60px;">PULANG</th>
                <th style="width: 80px;">STATUS</th>
                <th style="width: 80px;">METODE</th>
                <th>KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['position'] }}</td>
                    <td class="text-center">{{ $row['check_in'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['check_out'] ?? '-' }}</td>
                    <td class="text-center">
                        @php
                            $status = strtoupper($row['status']);
                            if ($status === 'PRESENT') $status = 'HADIR';
                            elseif ($status === 'LATE') $status = 'TERLAMBAT';
                            elseif ($status === 'ABSENT') $status = 'ALPA';
                        @endphp
                        {{ $status }}
                    </td>
                    <td class="text-center">
                        @php
                            $method = strtoupper($row['method'] ?? '-');
                            if ($method === 'MOBILE') $method = 'Mobile';
                            elseif ($method === 'FINGERPRINT') $method = 'Fingerprint';
                            elseif ($method === 'MANUAL') $method = 'Manual';
                        @endphp
                        {{ $method }}
                    </td>
                    <td>
                        {{ $row['notes'] }}
                        @if($row['is_ios'])
                            <br><small style="color: #666; font-style: italic;">(Pengguna IOS)</small>
                        @endif
                    </td>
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
