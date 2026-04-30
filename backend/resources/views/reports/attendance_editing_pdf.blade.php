<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Editing Absensi</title>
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
                <div class="title">LAPORAN EDITING ABSENSI</div>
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
            <td class="muted">Dicetak</td>
            <td class="muted">: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</td>
            <td></td>
            <td></td>
        </tr>
    </table>

    <table>
        <thead>
        <tr>
            <th style="width: 32px; text-align: center;">No</th>
            <th style="width: 80px; text-align: center;">Tanggal</th>
            <th style="width: 180px;">Pegawai</th>
            <th style="width: 150px;">Jabatan</th>
            <th style="width: 60px; text-align: center;">Masuk</th>
            <th style="width: 60px; text-align: center;">Pulang</th>
            <th style="width: 80px; text-align: center;">Metode</th>
            <th style="width: 90px; text-align: center;">Status</th>
            <th style="width: 220px;">Alasan Koreksi</th>
            <th style="width: 220px;">Catatan Admin</th>
            <th style="width: 120px;">Diedit Oleh</th>
            <th style="width: 110px;">Waktu Edit</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rows as $i => $row)
            @php
                $editor = $row->corrected_by_user_id ? ($editors->get($row->corrected_by_user_id) ?? null) : null;
                $method = strtoupper((string) ($row->method ?? '-'));
                if ($method === 'MOBILE') $method = 'Mobile';
                if ($method === 'FINGERPRINT') $method = 'Fingerprint';
                if ($method === 'MANUAL') $method = 'Manual';
                $status = strtoupper((string) ($row->status ?? '-'));
                if ($status === 'PRESENT') $status = 'HADIR';
                if ($status === 'LATE') $status = 'TERLAMBAT';
                if ($status === 'ABSENT') $status = 'ALPA';
            @endphp
            <tr>
                <td style="text-align: center;">{{ $i + 1 }}</td>
                <td style="text-align: center;">{{ optional($row->date)->format('Y-m-d') }}</td>
                <td>{{ optional($row->employee)->name }}</td>
                <td>{{ optional($row->employee)->position }}</td>
                <td style="text-align: center;">{{ $row->check_in ? $row->check_in->format('H:i') : '-' }}</td>
                <td style="text-align: center;">{{ $row->check_out ? $row->check_out->format('H:i') : '-' }}</td>
                <td style="text-align: center;">{{ $method }}</td>
                <td style="text-align: center;">{{ $status }}</td>
                <td>{{ $row->correction_reason }}</td>
                <td>{{ $row->admin_notes }}</td>
                <td>{{ $editor?->name ?? '-' }}</td>
                <td>{{ $row->corrected_at ? $row->corrected_at->format('Y-m-d H:i') : '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="12" style="text-align: center;">Tidak ada data editing pada periode ini.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
