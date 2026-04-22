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
    </style>
</head>
<body>
    <table class="header-table" style="width: 100%;">
        <tr>
            <td style="width: 50%; vertical-align: top;">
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
            <td style="width: 50%; vertical-align: middle; text-align: right;">
                <div class="title" style="margin-bottom: 0; text-align: right;">
                    @php
                        $typeName = strtoupper(optional($employee->type)->name ?? '');
                        $titleLabel = 'PEGAWAI';
                        if ($typeName === 'ASN') {
                            $titleLabel = 'PEGAWAI NEGERI SIPIL (PNS)';
                        }
                    @endphp
                    DAFTAR HADIR {{ $titleLabel }}<br>
                    DI LINGKUNGAN SEKRETARIAT BAWASLU KABUPATEN MAJALENGKA<br>
                    BULAN {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
                </div>
            </td>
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
            'DL' => '#F0E926',
            'SAKIT' => '#26A6F0',
            'IZIN' => '#26F03A',
            'CUTI' => '#F08426',
            'TANPA KETERANGAN' => '#F02926',
            'ALPA' => '#F02926',
            'TIDAK ABSEN MASUK' => '#F02926',
            'TIDAK ABSEN PULANG' => '#F02926',
            'MASUK TERLAMBAT > 2 JAM' => '#26F03A',
            'PULANG CEPAT' => '#26F03A',
            'WFH' => '#263AF0',
            'LIBUR' => '#e0e0e0',
            'LIBUR WEEKEND' => '#f2f2f2',
            'SECURITY_HADIR' => '#0d6efd',
            'PRAMUBAKTI_HADIR' => '#6f42c1',
        ];

        $statusDisplayMap = [
            'MASUK TERLAMBAT > 2 JAM' => 'IZIN MASUK TERLAMBAT',
            'PULANG CEPAT' => 'IZIN PULANG CEPAT',
        ];

        $statusAsLabel = [
            'DL', 'SAKIT', 'IZIN', 'CUTI', 'TANPA KETERANGAN', 'ALPA', 
            'TIDAK ABSEN MASUK', 'TIDAK ABSEN PULANG', 'MASUK TERLAMBAT > 2 JAM', 
            'PULANG CEPAT', 'WFH', 'SECURITY_HADIR', 'PRAMUBAKTI_HADIR'
        ];
    @endphp

    @foreach($rows as $chunk)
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
                    <th style="text-align: center; background-color: {{ $bg }}; color: {{ (str_contains($effectiveStatus, 'HADIR') || $effectiveStatus === 'WFH' || $effectiveStatus === 'ALPA') ? '#fff' : '#000' }}; width: 5%;">{{ $day['date'] }}</th>
                    <th style="text-align: center; width: 5%;">PARAF</th>
                @endforeach
                @php $emptyCells = 9 - count($chunk); @endphp
                @for($i = 0; $i < $emptyCells; $i++)
                    <th style="width: 5%;"></th>
                    <th style="width: 5%;"></th>
                @endfor
            </tr>
            <tr>
                <th style="background-color: #f2f2f2;">HARI</th>
                @foreach($chunk as $day)
                    <th style="text-align: center; font-size: 8px;">{{ $day['day_name'] }}</th>
                    <th></th>
                @endforeach
                @for($i = 0; $i < $emptyCells; $i++)
                    <th></th>
                    <th></th>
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
                        <td style="text-align: center; background-color: {{ $bg }}; color: #fff; font-size: 8px;" rowspan="2">{{ $label }}</td>
                    @else
                        <td style="text-align: center;">{{ $day['check_in'] }}</td>
                    @endif
                    <td></td>
                @endforeach
                @for($i = 0; $i < $emptyCells; $i++)
                    <td></td>
                    <td></td>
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
                    <td></td>
                    <td></td>
                @endfor
            </tr>
            </tbody>
        </table>
        <br>
    @endforeach

    <table class="legend-table" style="margin-top: 10px;">
        <tr>
            <td><span class="legend-color" style="background-color: #F0E926;"></span></td>
            <td>DL (Dinas Luar)</td>
            <td><span class="legend-color" style="background-color: #26A6F0;"></span></td>
            <td>Sakit</td>
            <td><span class="legend-color" style="background-color: #26F03A;"></span></td>
            <td>Izin</td>
        </tr>
        <tr>
            <td><span class="legend-color" style="background-color: #F08426;"></span></td>
            <td>Cuti</td>
            <td><span class="legend-color" style="background-color: #F02926;"></span></td>
            <td>Tanpa Keterangan / Alpa</td>
            <td><span class="legend-color" style="background-color: #F02926;"></span></td>
            <td>Tidak Absen Masuk / Pulang</td>
        </tr>
        <tr>
            <td><span class="legend-color" style="background-color: #26F03A;"></span></td>
            <td>Masuk Terlambat &gt; 2 Jam</td>
            <td><span class="legend-color" style="background-color: #26F03A;"></span></td>
            <td>Izin Pulang Cepat</td>
            <td><span class="legend-color" style="background-color: #263AF0;"></span></td>
            <td>WFH</td>
        </tr>
    </table>

    <table style="margin-top: 8px; width: 50%;">
        <tr>
            <td class="label">Terlambat</td>
            <td>: {{ $summaryLateMinutes ?? 0 }} menit</td>
        </tr>
        <tr>
            <td class="label">Lembur</td>
            <td>: {{ $summaryOvertimeMinutes ?? 0 }} menit</td>
        </tr>
        <tr>
            <td class="label">Izin</td>
            <td>: {{ $summaryLeave['IZIN'] ?? 0 }} x</td>
        </tr>
        <tr>
            <td class="label">Sakit</td>
            <td>: {{ $summaryLeave['SAKIT'] ?? 0 }} x</td>
        </tr>
        <tr>
            <td class="label">Cuti</td>
            <td>: {{ $summaryLeave['CUTI'] ?? 0 }} x</td>
        </tr>
        <tr>
            <td class="label">Alpa</td>
            <td>: {{ $summaryLeave['ALPA'] ?? 0 }} x</td>
        </tr>
    </table>
</body>
</html>
