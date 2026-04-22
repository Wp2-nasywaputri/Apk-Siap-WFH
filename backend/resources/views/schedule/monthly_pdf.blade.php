<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Jadwal Kerja Bulanan</title>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 8px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
        }
        .title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 10px;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        th, td {
            border: 1px solid #999;
            padding: 2px;
            text-align: center;
            overflow: hidden;
            word-wrap: break-word;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .name-col {
            width: 80px;
            text-align: left;
            padding-left: 4px;
        }
        .day-col {
            width: 20px;
        }
        .bg-wfo { background-color: #e8f5e9; }
        .bg-wfh { background-color: #fff9c4; }
        .bg-libur { background-color: #ffebee; color: #c62828; }
        .bg-tbl { background-color: #e3f2fd; color: #1565c0; }
        .weekend { background-color: #f5f5f5; }
        .holiday { background-color: #ffe0e0; }
        .footer {
            margin-top: 20px;
            font-size: 7px;
        }
        .legend {
            margin-top: 10px;
            font-size: 8px;
        }
        .legend-item {
            display: inline-block;
            margin-right: 15px;
        }
        .legend-box {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #999;
            vertical-align: middle;
            margin-right: 3px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">JADWAL KERJA PEGAWAI</div>
        <div class="subtitle">BAWASLU KABUPATEN MAJALENGKA</div>
        <div class="subtitle">BULAN {{ strtoupper(\Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y')) }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="name-col">NAMA PEGAWAI</th>
                @foreach($days as $d)
                    <th class="day-col {{ $d['isHoliday'] ? 'holiday' : ($d['isWeekend'] ? 'weekend' : '') }}">
                        {{ $d['day'] }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
                <tr>
                    <td class="name-col">{{ $employee->name }}</td>
                    @foreach($days as $d)
                        @php
                            $dateKey = $d['date'];
                            $type = $matrixType[$employee->id][$dateKey] ?? 'WFO';
                            $shift = $matrixShiftLabel[$employee->id][$dateKey] ?? '-';
                            $class = '';
                            if ($type === 'WFO') $class = 'bg-wfo';
                            elseif ($type === 'WFH') $class = 'bg-wfh';
                            elseif ($type === 'LIBUR') $class = 'bg-libur';
                            elseif ($type === 'TBL') $class = 'bg-tbl';
                            
                            // Check if it's weekend/holiday for background
                            if ($d['isHoliday']) $class .= ' holiday';
                            elseif ($d['isWeekend']) $class .= ' weekend';
                        @endphp
                        <td class="{{ $class }}">
                            @if($type === 'LIBUR')
                                L
                            @elseif($type === 'TBL')
                                TBL
                            @else
                                {{ $type }}<br>
                                <span style="font-size: 6px; color: #666;">{{ $shift }}</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="legend">
        <strong>KETERANGAN:</strong><br>
        <div class="legend-item"><span class="legend-box bg-wfo"></span> WFO: Work From Office</div>
        <div class="legend-item"><span class="legend-box bg-wfh"></span> WFH: Work From Home</div>
        <div class="legend-item"><span class="legend-box bg-libur"></span> L: Libur / Off</div>
        <div class="legend-item"><span class="legend-box bg-tbl"></span> TBL: Tugas Belajar</div>
    </div>

    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i:s') }}
    </div>
</body>
</html>
