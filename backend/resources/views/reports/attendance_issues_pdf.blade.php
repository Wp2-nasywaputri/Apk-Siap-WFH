<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Absensi Bermasalah</title>
    <style>
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 9px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000000; padding: 4px; vertical-align: top; }
        .no-border td { border: none; padding: 0; }
        .title { text-align: center; font-weight: bold; font-size: 12px; }
        .subtitle { text-align: center; font-size: 10px; margin-top: 2px; }
        .muted { color: #444; }
    </style>
</head>
<body>
    <table class="no-border" style="width: 100%; margin-bottom: 10px;">
        <tr>
            <td style="width: 30%; vertical-align: top;">
                @php
                    $logoPath = public_path('assets/logo/logo-bawaslu.png');
                    if (!file_exists($logoPath)) {
                        $logoPath = base_path('../logo bawaslu majalengka.png');
                    }
                @endphp
                @if(file_exists($logoPath))
                    <img src="{{ $logoPath }}" alt="Logo" style="height: 50px;">
                @endif
                <div style="font-size: 8px; margin-top: 5px;">
                    Jalan Letkol Abdul Gani No. 7 Majalengka<br>
                    Telp/Fax : 0233 (8292244)<br>
                    Laman : www.majalengkakab.bawaslu.go.id
                </div>
            </td>
            <td style="width: 40%; vertical-align: middle;">
                <div class="title">LAPORAN ABSENSI BERMASALAH</div>
                <div class="subtitle">SEKRETARIAT BAWASLU KABUPATEN MAJALENGKA</div>
            </td>
            <td style="width: 30%; vertical-align: top;"></td>
        </tr>
    </table>

    <table class="no-border" style="margin-bottom: 10px;">
        <tr>
            <td style="width: 120px;">Periode</td>
            <td>: {{ $periodLabel ?? '-' }}</td>
            <td style="width: 120px;">Pegawai</td>
            <td>: {{ $employee ? strtoupper($employee->name) : 'SEMUA PEGAWAI' }}</td>
        </tr>
        <tr>
            <td class="muted">Kriteria</td>
            <td class="muted">: ALPA / HANYA ABSEN MASUK / HANYA ABSEN KELUAR</td>
            <td class="muted">Dicetak</td>
            <td class="muted">: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</td>
        </tr>
    </table>

    <div style="font-weight: bold; margin-bottom: 6px;">Ringkasan per Pegawai</div>
    <table style="margin-bottom: 12px;">
        <thead>
        <tr>
            <th style="width: 32px; text-align: center;">No</th>
            <th>Pegawai</th>
            <th>Jabatan</th>
            <th style="width: 70px; text-align: center;">Total</th>
            <th style="width: 70px; text-align: center;">Alpa</th>
            <th style="width: 120px; text-align: center;">Hanya Absen Masuk</th>
            <th style="width: 120px; text-align: center;">Hanya Absen Keluar</th>
        </tr>
        </thead>
        <tbody>
        @forelse($summary as $i => $s)
            <tr>
                <td style="text-align: center;">{{ $i + 1 }}</td>
                <td>{{ $s['employee_name'] }}</td>
                <td>{{ $s['position'] }}</td>
                <td style="text-align: center;">{{ $s['total'] }}</td>
                <td style="text-align: center;">{{ $s['alpa'] }}</td>
                <td style="text-align: center;">{{ $s['only_in'] }}</td>
                <td style="text-align: center;">{{ $s['only_out'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align: center;">Tidak ada data bermasalah pada periode ini.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="font-weight: bold; margin-bottom: 6px;">Detail Absensi Bermasalah</div>
    <table>
        <thead>
        <tr>
            <th style="width: 32px; text-align: center;">No</th>
            <th style="width: 80px; text-align: center;">Tanggal</th>
            <th style="width: 70px; text-align: center;">Hari</th>
            <th style="width: 180px;">Pegawai</th>
            <th style="width: 160px;">Jabatan</th>
            <th style="width: 125px;">Masalah</th>
            <th style="width: 55px; text-align: center;">Masuk</th>
            <th style="width: 55px; text-align: center;">Pulang</th>
            <th style="width: 85px; text-align: center;">Metode</th>
            <th>Catatan</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rows as $i => $r)
            <tr>
                <td style="text-align: center;">{{ $i + 1 }}</td>
                <td style="text-align: center;">{{ $r['date'] }}</td>
                <td style="text-align: center;">{{ $r['day_name'] }}</td>
                <td>{{ $r['employee_name'] }}</td>
                <td>{{ $r['position'] }}</td>
                <td>{{ $r['issue'] }}</td>
                <td style="text-align: center;">{{ $r['check_in'] }}</td>
                <td style="text-align: center;">{{ $r['check_out'] }}</td>
                <td style="text-align: center;">{{ $r['method'] }}</td>
                <td>{{ $r['notes'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" style="text-align: center;">Tidak ada data bermasalah pada periode ini.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
