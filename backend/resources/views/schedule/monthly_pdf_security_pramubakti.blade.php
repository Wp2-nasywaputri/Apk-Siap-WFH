<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Jadwal Kerja Bulanan Security & Pramubakti</title>
    <style>
        @page {
            size: 330mm 210mm;
            margin-top: 12mm;
            margin-bottom: 10mm;
            margin-left: 10mm;
            margin-right: 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 6pt;
            color: #000;
            line-height: 1.1;
            margin: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 2mm;
            line-height: 1.1;
        }
        .title {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 8pt;
            font-weight: bold;
            margin-top: 0.5mm;
        }
        table {
            width: auto;
            border-collapse: collapse;
            table-layout: fixed;
            border: 0.5pt solid #000;
            margin: 0 auto;
        }
        th, td {
            border: 0.5pt solid #000;
            padding: 0.6mm 0.3mm;
            text-align: center;
            vertical-align: middle;
            overflow: hidden;
            word-break: break-word;
        }
        th {
            background-color: #fff;
            font-weight: bold;
        }
        .no-col { width: 7mm !important; font-size: 7pt; }
        .name-col {
            width: 50mm !important;
            text-align: left;
            padding-left: 1.2mm;
            font-size: 8pt;
            white-space: nowrap;
            text-overflow: ellipsis;
            word-break: normal;
        }
        .day-col { width: 4mm !important; min-width: 4mm !important; max-width: 4mm !important; font-size: 5pt; padding: 0.4mm 0.2mm; }
        tbody td { height: 7.5mm; }

        .bg-wfo { background-color: #38761d !important; color: #fff !important; }
        .bg-wfh { background-color: #ffff00 !important; color: #000 !important; }
        .bg-libur { background-color: #ff0000 !important; color: #fff !important; }
        .bg-tbl { background-color: #0000ff !important; color: #fff !important; }

        .legend {
            margin-top: 2.5mm;
            font-size: 8pt;
        }
        .legend-row {
            margin-bottom: 1mm;
        }
        .legend-box {
            display: inline-block;
            width: 12px;
            height: 9px;
            border: 0.5pt solid #000;
            vertical-align: middle;
            margin-right: 4px;
        }

        .footer-container {
            width: 100%;
            margin-top: 6mm;
        }
        .footer-left {
            float: left;
            width: 65%;
        }
        .footer-right {
            float: right;
            width: 35%;
            text-align: center;
            font-size: 9pt;
        }
        .signature-image {
            display: block;
            width: 70px;
            height: auto;
            margin: 2mm auto;
        }
        .signature-name {
            font-weight: bold;
            margin-top: 1mm;
            font-size: 10pt;
        }
        .clearfix { clear: both; }
    </style>
</head>
<body>
    @php
        $shiftNames = collect($shifts ?? [])->pluck('shift_name')->map(fn ($s) => (string) $s)->values();
        $shortShift = function (?string $shiftLabel): string {
            $label = strtoupper(trim((string) $shiftLabel));
            if ($label === '' || $label === '-') {
                return '';
            }
            $lower = strtolower($label);
            if (str_contains($lower, 'pagi')) return 'P';
            if (str_contains($lower, 'siang')) return 'S';
            if (str_contains($lower, 'sore')) return 'SR';
            if (str_contains($lower, 'malam')) return 'M';
            if (str_contains($lower, 'pramu')) return 'PR';
            $parts = preg_split('/\s+/', $label) ?: [$label];
            $abbr = '';
            foreach ($parts as $p) {
                $abbr .= mb_substr($p, 0, 1);
                if (mb_strlen($abbr) >= 3) break;
            }
            return $abbr !== '' ? $abbr : mb_substr($label, 0, 3);
        };
    @endphp

    <div class="header">
        <div class="title">JADWAL KERJA SECURITY & PRAMUBAKTI</div>
        <div class="subtitle">BULAN {{ strtoupper(\Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y')) }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" class="no-col">No</th>
                <th rowspan="2" class="name-col">NAMA</th>
                <th colspan="{{ count($days) }}">Tanggal</th>
            </tr>
            <tr>
                @foreach($days as $d)
                    <th class="day-col">{{ $d['day'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $index => $employee)
                <tr>
                    <td class="no-col">{{ $index + 1 }}</td>
                    <td class="name-col">{{ strtoupper($employee->name) }}</td>
                    @foreach($days as $d)
                        @php
                            $dateKey = $d['date'];
                            $type = $matrixType[$employee->id][$dateKey] ?? 'WFO';
                            $shiftLabel = $matrixShiftLabel[$employee->id][$dateKey] ?? '-';
                            $cellText = '';
                            if ($type === 'LIBUR') {
                                $cellText = 'L';
                            } elseif ($type === 'TBL') {
                                $cellText = 'TBL';
                            } else {
                                $cellText = $shortShift($shiftLabel);
                            }

                            $class = '';
                            if ($type === 'WFO') $class = 'bg-wfo';
                            elseif ($type === 'WFH') $class = 'bg-wfh';
                            elseif ($type === 'LIBUR') $class = 'bg-libur';
                            elseif ($type === 'TBL') $class = 'bg-tbl';
                        @endphp
                        <td class="day-col {{ $class }}">{{ $cellText }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer-container">
        <div class="footer-left">
            <div class="legend">
                <div class="legend-row">
                    Keterangan:
                    <span class="legend-box bg-wfo"></span> WFO
                    <span class="legend-box bg-libur"></span> Libur
                    <span style="margin-left: 10px;">Kode Shift: P=Shift Pagi, S=Shift Siang, SR=Shift Sore, PR=Pramubakti</span>
                </div>
                @if($shiftNames->isNotEmpty())
                    <div style="margin-top: 1mm;">
                        Shift tersedia: {{ $shiftNames->implode(', ') }}
                    </div>
                @endif
            </div>
        </div>
        <div class="footer-right">
            <div>Majalengka, {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('d F Y') }}</div>
            <div style="margin-top: 2mm;">Ketua</div>
            <div class="signature-wrapper">
                <img src="{{ public_path('images/ttd.png') }}" class="signature-image">
            </div>
            <div class="signature-name">DEDE ROSADA, S.H., S.Pd</div>
        </div>
        <div class="clearfix"></div>
    </div>
</body>
</html>
