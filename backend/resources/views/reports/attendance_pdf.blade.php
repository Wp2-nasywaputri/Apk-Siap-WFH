<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Hadir Pegawai</title>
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
        .subtitle {
            text-align: center;
            margin-bottom: 15px;
        }
        .label {
            width: 80px;
        }
        .legend-table td {
            border: none;
            padding: 2px 6px;
        }
        .legend-color {
            width: 30px;
            height: 10px;
            display: inline-block;
            border: 1px solid #000000;
        }
        .empty-cell {
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
        }
    </style>
</head>
<body>
    <table class="header-table" style="width: 100%;">
        <tr>
            <td style="width: 30%; vertical-align: top;">
                @php
                    $logoPath = public_path('assets/logo/logo-bawaslu.png');
                    if (!file_exists($logoPath)) {
                        $logoPath = base_path('../logo bawaslu majalengka.png');
                    }
                @endphp
                @if(file_exists($logoPath))
                    <img src="{{ $logoPath }}" alt="Logo Bawaslu" style="height: 60px;">
                @endif
                <div style="font-size: 8px; margin-top: 5px;">
                    Jalan Letkol Abdul Gani No. 7 Majalengka<br>
                    Telp/Fax : 0233 (8292244)<br>
                    Laman : <a href="https://www.majalengkakab.bawaslu.go.id" style="text-decoration: none; color: #000;">www.majalengkakab.bawaslu.go.id</a>
                </div>
            </td>
            <td style="width: 40%; vertical-align: middle; text-align: center;">
                <div class="title" style="margin-bottom: 0; text-align: center;">
                    @php
                        $typeName = strtoupper(optional($employee->type)->name ?? '');
                        $tipeAsn = strtoupper($employee->tipe_asn ?? '');
                        
                        $titleLabel = 'PEGAWAI';
                        if ($typeName === 'ASN') {
                            if ($tipeAsn === 'PPPK') {
                                $titleLabel = 'PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA (PPPK)';
                            } else {
                                $titleLabel = 'PEGAWAI NEGERI SIPIL (PNS)';
                            }
                        }
                    @endphp
                    DAFTAR HADIR {{ $titleLabel }}<br>
                    DI LINGKUNGAN SEKRETARIAT BAWASLU KABUPATEN MAJALENGKA<br>
                    BULAN {{ strtoupper(\Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y')) }}
                </div>
            </td>
            <td style="width: 30%; vertical-align: top;"></td>
        </tr>
    </table>

    <table style="margin-top: 15px; margin-bottom: 10px; border: none;" class="header-table">
        <tr>
            <td class="label" style="width: 100px;">NAMA</td>
            <td>: {{ strtoupper($employee->name) }}</td>
        </tr>
        @if($employee->isAsn())
        <tr>
            <td class="label">NIP PNS</td>
            <td>: {{ $employee->nip }}</td>
        </tr>
        <tr>
            <td class="label">GOLONGAN</td>
            <td>: {{ $employee->golongan }}</td>
        </tr>
        @endif
        <tr>
            <td class="label">JABATAN</td>
            <td>: {{ strtoupper($employee->position) }}</td>
        </tr>
    </table>

    @php
        $statusColors = [
            'DL' => '#FFFF00', // Kuning
            'SAKIT' => '#008000', // Hijau
            'IZIN' => '#ADD8E6', // Biru Muda (LightBlue)
            'WFH' => '#00008B', // Biru Tua (DarkBlue)
            'CUTI' => '#FFA500', // Orange
            'PULANG CEPAT' => '#FFC0CB', // Pink
            'IZIN MASUK TERLAMBAT' => '#800080', // Ungu
            'TL-1' => '#FF8C00', // DarkOrange
            'TL-2' => '#FF8C00', // DarkOrange
            'TL-3' => '#FF8C00', // DarkOrange
            'TERLAMBAT' => '#FF8C00', // DarkOrange
            'TIDAK ABSEN MASUK' => '#000000', // Hitam
            'TIDAK ABSEN PULANG' => '#808080', // Abu-Abu
            'ALPA' => '#FF0000', // Merah
            'TANPA KETERANGAN' => '#FF0000', // Merah (Sama dengan Alpa)
            'LIBUR' => '#e0e0e0',
            'LIBUR WEEKEND' => '#f2f2f2',
            'SECURITY_HADIR' => '#0d6efd',
            'PRAMUBAKTI_HADIR' => '#6f42c1',
        ];

        $statusDisplayMap = [
            'IZIN MASUK TERLAMBAT' => 'IZIN MASUK TERLAMBAT',
            'PULANG CEPAT' => 'IZIN PULANG CEPAT',
        ];

        $statusAsLabel = [
            'DL', 'SAKIT', 'IZIN', 'CUTI', 'TANPA KETERANGAN', 'ALPA', 
            'IZIN MASUK TERLAMBAT', 'TL-1', 'TL-2', 'TL-3', 'TERLAMBAT',
            'PULANG CEPAT', 'WFH', 'SECURITY_HADIR', 'PRAMUBAKTI_HADIR'
        ];
    @endphp

    @foreach($rows as $chunk)
        @php
            $chunkSize = 9;
            $dayColumnWidth = 90 / ($chunkSize * 2);
            $emptyCells = max(0, $chunkSize - count($chunk));
        @endphp
        <table style="table-layout: fixed; width: 100%;">
            <thead>
            <tr>
                <th style="width: 10%; background-color: #f2f2f2;">TANGGAL</th>
                @foreach($chunk as $day)
                    @php
                        $effectiveStatus = $day['status'];
                        if ($effectiveStatus === '' && !empty($day['check_in'])) {
                            if ($employee->isSecurity()) { $effectiveStatus = 'SECURITY_HADIR'; }
                            elseif ($employee->isPramubakti()) { $effectiveStatus = 'PRAMUBAKTI_HADIR'; }
                        }
                        $bg = $effectiveStatus && isset($statusColors[$effectiveStatus]) ? $statusColors[$effectiveStatus] : '#ffffff';
                    @endphp
                    <th style="text-align: center; background-color: {{ $bg }}; color: {{ (str_contains($effectiveStatus, 'HADIR') || in_array($effectiveStatus, ['WFH', 'ALPA', 'TANPA KETERANGAN', 'TIDAK ABSEN MASUK', 'TIDAK ABSEN PULANG', 'IZIN MASUK TERLAMBAT', 'TL-1', 'TL-2', 'TL-3', 'TERLAMBAT', 'SAKIT'])) ? '#fff' : '#000' }}; width: {{ $dayColumnWidth }}%;">{{ $day['date'] }}</th>
                    <th style="text-align: center; width: {{ $dayColumnWidth }}%;">PARAF</th>
                @endforeach
                @for($i = 0; $i < $emptyCells; $i++)
                    <th class="empty-cell" style="width: {{ $dayColumnWidth }}%;">&nbsp;</th>
                    <th class="empty-cell" style="width: {{ $dayColumnWidth }}%;">&nbsp;</th>
                @endfor
            </tr>
            <tr>
                <th style="background-color: #f2f2f2;">HARI</th>
                @foreach($chunk as $day)
                    <th style="text-align: center; font-size: 8px;">{{ $day['day_name'] }}</th>
                    <th></th>
                @endforeach
                @for($i = 0; $i < $emptyCells; $i++)
                    <th class="empty-cell" style="width: {{ $dayColumnWidth }}%;">&nbsp;</th>
                    <th class="empty-cell" style="width: {{ $dayColumnWidth }}%;">&nbsp;</th>
                @endfor
            </tr>
            </thead>
            <tbody>
            <tr>
                <th style="background-color: #f2f2f2;">JAM DATANG</th>
                @foreach($chunk as $day)
                    @php
                        $effectiveStatus = $day['status'];
                        if ($effectiveStatus === '' && !empty($day['check_in'])) {
                            if ($employee->isSecurity()) { $effectiveStatus = 'SECURITY_HADIR'; }
                            elseif ($employee->isPramubakti()) { $effectiveStatus = 'PRAMUBAKTI_HADIR'; }
                        }
                        $bg = $effectiveStatus && isset($statusColors[$effectiveStatus]) ? $statusColors[$effectiveStatus] : '#ffffff';
                        $showStatus = $effectiveStatus && in_array($effectiveStatus, $statusAsLabel, true);
                        $label = $statusDisplayMap[$effectiveStatus] ?? $effectiveStatus;
                        if (str_contains($effectiveStatus, 'HADIR')) { $label = 'HADIR'; }
                    @endphp
                    @if($showStatus)
                        <td style="text-align: center; background-color: {{ $bg }}; color: {{ in_array($effectiveStatus, ['WFH', 'ALPA', 'TANPA KETERANGAN', 'TIDAK ABSEN MASUK', 'TIDAK ABSEN PULANG', 'IZIN MASUK TERLAMBAT', 'TL-1', 'TL-2', 'TL-3', 'TERLAMBAT', 'SAKIT', 'SECURITY_HADIR', 'PRAMUBAKTI_HADIR']) ? '#fff' : '#000' }}; font-size: 8px;" rowspan="2">{{ $label }}</td>
                    @else
                        <td style="text-align: center;">{{ $day['check_in'] }}</td>
                    @endif
                    <td></td>
                @endforeach
                @for($i = 0; $i < $emptyCells; $i++)
                    <td class="empty-cell">&nbsp;</td>
                    <td class="empty-cell">&nbsp;</td>
                @endfor
            </tr>
            <tr>
                <th style="background-color: #f2f2f2;">JAM PULANG</th>
                @foreach($chunk as $day)
                    @php
                        $effectiveStatus = $day['status'];
                        if ($effectiveStatus === '' && !empty($day['check_in'])) {
                            if ($employee->isSecurity()) { $effectiveStatus = 'SECURITY_HADIR'; }
                            elseif ($employee->isPramubakti()) { $effectiveStatus = 'PRAMUBAKTI_HADIR'; }
                        }
                        $showStatus = $effectiveStatus && in_array($effectiveStatus, $statusAsLabel, true);
                    @endphp
                    @if(!$showStatus)
                        <td style="text-align: center;">{{ $day['check_out'] }}</td>
                    @endif
                    <td></td>
                @endforeach
                @for($i = 0; $i < $emptyCells; $i++)
                    <td class="empty-cell">&nbsp;</td>
                    <td class="empty-cell">&nbsp;</td>
                @endfor
            </tr>
            </tbody>
        </table>
        <div style="height: 6px;"></div>
    @endforeach

    @php
        $kepalaSekretariat = \App\Models\Employee::query()
            ->with('type')
            ->where('status', 'active')
            ->whereNotNull('position')
            ->whereRaw('upper(position) like ?', ['%KEPALA SEKRETARIAT%'])
            ->orderByRaw('COALESCE(sort_order, 999999)')
            ->orderBy('name')
            ->first();

        $signerNameRaw = trim((string) ($kepalaSekretariat?->name ?? ''));
        if ($signerNameRaw === '') {
            $signerNameRaw = '................................................';
        }
        $signerName = $signerNameRaw;
    @endphp

    <table style="width: 100%; border: none; margin-top: 8px;" class="header-table">
        <tr>
            <td style="width: 65%; vertical-align: top; border: none;">
                <table class="legend-table" style="width: 100%; border: none; font-size: 9px;">
                    <tr>
                        <td style="width: 50%;"><span class="legend-color" style="background-color: #FFFF00;"></span> Dinas Luar</td>
                        <td style="width: 50%;"><span class="legend-color" style="background-color: #008000;"></span> Sakit</td>
                    </tr>
                    <tr>
                        <td><span class="legend-color" style="background-color: #ADD8E6;"></span> Izin</td>
                        <td><span class="legend-color" style="background-color: #00008B;"></span> WFH</td>
                    </tr>
                    <tr>
                        <td><span class="legend-color" style="background-color: #FFA500;"></span> Cuti</td>
                        <td><span class="legend-color" style="background-color: #FFC0CB;"></span> Izin Pulang Cepat</td>
                    </tr>
                    <tr>
                        <td><span class="legend-color" style="background-color: #800080;"></span> Izin Masuk Terlambat</td>
                        <td><span class="legend-color" style="background-color: #000000;"></span> Tidak Absen Masuk</td>
                    </tr>
                    <tr>
                        <td><span class="legend-color" style="background-color: #FF8C00;"></span> TL-1 / TL-2 / Terlambat (TL3)</td>
                        <td><span class="legend-color" style="background-color: #808080;"></span> Tidak Absen Pulang</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><span class="legend-color" style="background-color: #FF0000;"></span> Alpa</td>
                    </tr>
                </table>
            </td>
            <td style="width: 35%; text-align: center; vertical-align: top; border: none; font-size: 10px;">
                Majalengka, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                Kepala Sekretariat<br><br><br><br>
                <strong>{{ $signerName }}</strong><br>
                NIP. {{ $kepalaSekretariat?->nip ?: '-' }}
            </td>
        </tr>
    </table>
</body>
</html>
