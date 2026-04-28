<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap WFH Harian</title>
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
        .img-selfie { width: 40px; height: 40px; object-fit: cover; }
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
        <div class="title">REKAP PRESENSI WFH HARIAN</div>
        <div class="subtitle">BAWASLU KABUPATEN MAJALENGKA</div>
        <div class="subtitle">Tanggal: {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">NO</th>
                <th>NAMA PEGAWAI</th>
                <th style="width: 50px;">JAM MASUK</th>
                <th style="width: 50px;">JAM PULANG</th>
                <th style="width: 45px;">FOTO MASUK</th>
                <th style="width: 45px;">FOTO PULANG</th>
                <th style="width: 100px;">STATUS KEHADIRAN</th>
                <th>KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td class="text-center">{{ $row['check_in'] ?? '-' }}</td>
                    <td class="text-center">{{ $row['check_out'] ?? '-' }}</td>
                    <td class="text-center">
                        @if($row['photo_in'])
                            <img src="{{ public_path('storage/' . $row['photo_in']) }}" class="img-selfie">
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @if($row['photo_out'])
                            <img src="{{ public_path('storage/' . $row['photo_out']) }}" class="img-selfie">
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
                        @php
                            $status = strtoupper($row['status'] ?? '');
                            if ($status === 'PRESENT') $status = 'HADIR';
                            elseif ($status === 'LATE') $status = 'TERLAMBAT';
                            elseif ($status === 'ABSENT') $status = 'ALPA';
                        @endphp
                        {{ $status !== '' ? $status : '-' }}
                    </td>
                    <td style="font-size: 8px;">
                        @php
                            $lines = $row['notes_lines'] ?? [];
                        @endphp
                        @if(is_array($lines) && count($lines) > 0)
                            @foreach($lines as $line)
                                <div>{{ $line }}</div>
                            @endforeach
                        @else
                            -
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
