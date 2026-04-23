<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Uang Makan</title>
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
        .text-right { text-align: right; }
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
        <div class="title">REKAPITULASI UANG MAKAN PEGAWAI</div>
        <div class="subtitle">BAWASLU KABUPATEN MAJALENGKA</div>
        <div class="subtitle">Bulan: {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">NO</th>
                <th>NAMA PEGAWAI</th>
                <th>TIPE / GOL</th>
                <th style="width: 60px;">HADIR (HARI)</th>
                <th style="width: 80px;">RATE / HARI</th>
                <th style="width: 100px;">TOTAL DITERIMA</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($data as $index => $row)
                @php $grandTotal += $row['total_amount']; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td class="text-center">{{ $row['type'] }} {{ $row['golongan'] ? '/ '.$row['golongan'] : '' }}</td>
                    <td class="text-center">{{ $row['attendance_count'] }}</td>
                    <td class="text-right">Rp {{ number_format($row['rate'], 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($row['total_amount'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right">GRAND TOTAL</th>
                <th class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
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
