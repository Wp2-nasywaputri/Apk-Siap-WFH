<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Izin & Koreksi</title>
    <style>
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 10px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 4px; }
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
                    <img src="{{ $logoPath }}" alt="Logo" style="height: 55px;">
                @endif
                <div style="font-size: 8px; margin-top: 5px;">
                    Jalan Letkol Abdul Gani No. 7 Majalengka<br>
                    Telp/Fax : 0233 (8292244)<br>
                    Laman : www.majalengkakab.bawaslu.go.id
                </div>
            </td>
            <td style="width: 40%; vertical-align: middle;">
                <div class="title">LAPORAN IZIN DAN KOREKSI ABSENSI</div>
                <div class="subtitle">SEKRETARIAT BAWASLU KABUPATEN MAJALENGKA</div>
            </td>
            <td style="width: 30%; vertical-align: top;"></td>
        </tr>
    </table>

    <table class="no-border" style="margin-bottom: 10px;">
        <tr>
            <td style="width: 120px;">Pegawai</td>
            <td>: {{ $employee ? strtoupper($employee->name) : 'SEMUA PEGAWAI' }}</td>
            <td style="width: 120px;">Tanggal</td>
            <td>: {{ $date ? $date->translatedFormat('d F Y') : '-' }}</td>
        </tr>
        <tr>
            <td>Jenis</td>
            <td>: {{ $type ? ($leaveLabelMap[$type->name] ?? $type->name) : '-' }}</td>
            <td class="muted">Dicetak</td>
            <td class="muted">: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</td>
        </tr>
    </table>

    <table>
        <thead>
        <tr>
            <th style="width: 35px; text-align: center;">No</th>
            <th style="width: 90px; text-align: center;">Tanggal</th>
            <th style="width: 220px;">Pegawai</th>
            <th style="width: 160px;">Jenis</th>
            <th>Keterangan</th>
            <th style="width: 90px; text-align: center;">Status</th>
            <th style="width: 160px;">Bukti</th>
        </tr>
        </thead>
        <tbody>
        @forelse($leaves as $i => $leave)
            <tr>
                <td style="text-align: center;">{{ $i + 1 }}</td>
                <td style="text-align: center;">{{ optional($leave->date)->format('Y-m-d') }}</td>
                <td>{{ optional($leave->employee)->name }}</td>
                <td>{{ $leaveLabelMap[optional($leave->type)->name] ?? optional($leave->type)->name }}</td>
                <td>{{ $leave->description }}</td>
                <td style="text-align: center;">{{ strtoupper((string) $leave->status) }}</td>
                <td>{{ $leave->proof_original_name ?: ($leave->proof_path ? basename($leave->proof_path) : '-') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada data.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
