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
    <table class="header-table">
        <tr>
            <td style="width: 25%; vertical-align: top;">
                @php
                    $logoPublic = public_path('logo bawaslu majalengka.png');
                    $logoRoot = base_path('../logo bawaslu majalengka.png');
                    $logoPath = null;
                    if (file_exists($logoPublic)) {
                        $logoPath = $logoPublic;
                    } elseif (file_exists($logoRoot)) {
                        $logoPath = realpath($logoRoot) ?: $logoRoot;
                    }
                @endphp
                @if($logoPath)
                    <img src="{{ $logoPath }}" alt="Logo Bawaslu" style="height: 70px;">
                @else
                    <strong>BAWASLU</strong><br>
                    KABUPATEN MAJALENGKA
                @endif
            </td>
            <td>
                <div class="title">
                    DAFTAR HADIR PEGAWAI<br>
                    DI LINGKUNGAN SEKRETARIAT BAWASLU KABUPATEN MAJALENGKA<br>
                    BULAN {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}
                </div>
            </td>
        </tr>
    </table>

    <table style="margin-top: 10px; margin-bottom: 10px;">
        <tr>
            <td class="label">NAMA</td>
            <td>: {{ $employee->name }}</td>
        </tr>
        <tr>
            <td class="label">JABATAN</td>
            <td>: {{ $employee->position }}</td>
        </tr>
    </table>

    @php
        $statusColors = [
            'DL' => '#ffff00',
            'SAKIT' => '#00ff00',
            'IZIN' => '#00ffff',
            'CUTI' => '#ffa500',
            'TANPA KETERANGAN' => '#ff9999',
            'ALPA' => '#ff9999',
            'LUPA ABSEN MASUK' => '#ffccff',
            'LUPA ABSEN PULANG' => '#ffccff',
            'MASUK TERLAMBAT > 2 JAM' => '#ffd700',
            'PULANG CEPAT' => '#ffb347',
            'WFH' => '#0000ff',
            'LIBUR' => '#e0e0e0',
            'LIBUR WEEKEND' => '#f2f2f2',
        ];

        $statusDisplayMap = [
            'MASUK TERLAMBAT > 2 JAM' => 'IZIN MASUK TERLAMBAT',
            'PULANG CEPAT' => 'IZIN PULANG CEPAT',
        ];

        $statusAsLabel = ['DL','SAKIT','IZIN','CUTI','TANPA KETERANGAN','ALPA','LUPA ABSEN MASUK','LUPA ABSEN PULANG','MASUK TERLAMBAT > 2 JAM','PULANG CEPAT','WFH'];
    @endphp

    @foreach($rows as $chunk)
        <table>
            <thead>
            <tr>
                @foreach($chunk as $day)
                    @php
                        $bg = $day['status'] && isset($statusColors[$day['status']]) ? $statusColors[$day['status']] : '#ffffff';
                    @endphp
                    <th style="text-align: center; background-color: {{ $bg }};">TANGGAL {{ $day['date'] }}</th>
                    <th style="text-align: center;">
                        @if(!empty($day['needs_paraf']))
                            PARAF
                        @endif
                    </th>
                @endforeach
            </tr>
            <tr>
                @foreach($chunk as $day)
                    <th style="text-align: center;">{{ $day['day_name'] }}</th>
                    <th></th>
                @endforeach
            </tr>
            </thead>
            <tbody>
            <tr>
                @foreach($chunk as $day)
                    @php
                        $bg = $day['status'] && isset($statusColors[$day['status']]) ? $statusColors[$day['status']] : '#ffffff';
                        $showStatus = $day['status'] && in_array($day['status'], $statusAsLabel, true);
                        $label = $statusDisplayMap[$day['status']] ?? $day['status'];
                    @endphp
                    @if($showStatus)
                        <td style="text-align: center; background-color: {{ $bg }};" rowspan="2">{{ $label }}</td>
                    @else
                        <td style="text-align: center;">{{ $day['check_in'] }}</td>
                    @endif
                    <td></td>
                @endforeach
            </tr>
            <tr>
                @foreach($chunk as $day)
                    @php
                        $showStatus = $day['status'] && in_array($day['status'], $statusAsLabel, true);
                    @endphp
                    @if(!$showStatus)
                        <td style="text-align: center;">{{ $day['check_out'] }}</td>
                    @endif
                    <td></td>
                @endforeach
            </tr>
            </tbody>
        </table>
        <br>
    @endforeach

    <table class="legend-table" style="margin-top: 10px;">
        <tr>
            <td><span class="legend-color" style="background-color: #ffff00;"></span></td>
            <td>DL (Dinas Luar)</td>
            <td><span class="legend-color" style="background-color: #00ff00;"></span></td>
            <td>Sakit</td>
            <td><span class="legend-color" style="background-color: #00ffff;"></span></td>
            <td>Izin</td>
        </tr>
        <tr>
            <td><span class="legend-color" style="background-color: #ffa500;"></span></td>
            <td>Cuti</td>
            <td><span class="legend-color" style="background-color: #ff9999;"></span></td>
            <td>Tanpa Keterangan / Alpa</td>
            <td><span class="legend-color" style="background-color: #ffccff;"></span></td>
            <td>Lupa Absen Masuk / Pulang</td>
        </tr>
        <tr>
            <td><span class="legend-color" style="background-color: #ffd700;"></span></td>
            <td>Masuk Terlambat &gt; 2 Jam</td>
            <td><span class="legend-color" style="background-color: #ffb347;"></span></td>
            <td>Pulang Cepat</td>
            <td><span class="legend-color" style="background-color: #0000ff;"></span></td>
            <td>WFH</td>
        </tr>
        <tr>
            <td><span class="legend-color" style="background-color: #e0e0e0;"></span></td>
            <td>Libur (Hari Libur)</td>
            <td><span class="legend-color" style="background-color: #f2f2f2;"></span></td>
            <td>Libur (Sabtu/Minggu)</td>
            <td></td>
            <td></td>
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
