<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Jadwal Kerja Bulanan</title>
    <style>
        @page {
            margin: 0.3cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 6px;
            color: #000;
            line-height: 1.1;
        }
        .header {
            text-align: center;
            margin-bottom: 5px;
        }
        .title {
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 7px;
            font-weight: bold;
            margin-top: 1px;
        }
        table {
            width: 200mm;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1pt solid #000;
            margin-left: auto;
            margin-right: auto;
        }
        th, td {
            border: 0.5pt solid #000;
            padding: 0;
            text-align: center;
            vertical-align: middle;
            word-wrap: normal;
            white-space: nowrap;
        }
        th {
            background-color: #fff;
            font-weight: bold;
            height: 20px;
        }
        .no-col { width: 5mm; }
        .name-col { width: 75mm; text-align: left; padding-left: 2px; font-size: 6px; }
        .day-col { width: 3.8mm; font-size: 5px; }
        
        /* Baris data diperbesar 2x lipat */
        tbody td {
            height: 24px;
        }
        
        /* Warna sesuai gambar */
        .bg-wfo { background-color: #38761d !important; } /* Hijau Tua */
        .bg-wfh { background-color: #ffff00 !important; } /* Kuning */
        .bg-libur { background-color: #ff0000 !important; } /* Merah */
        .bg-tbl { background-color: #0000ff !important; color: #fff !important; } /* Biru */

        .legend {
            margin-top: 5px;
            font-size: 6px;
        }
        .legend-row {
            margin-bottom: 2px;
        }
        .legend-box {
            display: inline-block;
            width: 10px;
            height: 8px;
            border: 0.5pt solid #000;
            vertical-align: middle;
            margin-right: 3px;
        }
        .footer-container {
            width: 100%;
            margin-top: 10px;
        }
        .footer-left {
            float: left;
            width: 65%;
        }
        .footer-right {
            float: right;
            width: 30%;
            text-align: center;
        }
        .qr-placeholder {
            width: 45px;
            height: 45px;
            border: 0.5pt solid #ccc;
            margin: 3px auto;
            line-height: 45px;
            font-size: 5px;
            color: #999;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            margin-top: 3px;
            font-size: 7px;
        }
        .clearfix { clear: both; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">JADWAL KERJA BAWASLU KABUPATEN MAJALENGKA</div>
        <div class="subtitle">BULAN {{ strtoupper(\Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y')) }}</div>
    </div>

    <table>
        <colgroup>
            <col style="width: 5mm;">
            <col style="width: 75mm;">
            @foreach($days as $d)
                <col style="width: 3.87mm;">
            @endforeach
        </colgroup>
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
                            $class = '';
                            if ($type === 'WFO') $class = 'bg-wfo';
                            elseif ($type === 'WFH') $class = 'bg-wfh';
                            elseif ($type === 'LIBUR') $class = 'bg-libur';
                            elseif ($type === 'TBL') $class = 'bg-tbl';
                        @endphp
                        <td class="{{ $class }}"></td>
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
                    <span class="legend-box bg-wfh"></span> WFH
                    <span class="legend-box bg-libur"></span> Libur
                </div>
                <div style="font-style: italic; margin-top: 5px; width: 80%;">
                    Selama melaksanakan WFH seluruh pegawai wajib mengaktifkan alat komunikasi dan perangkat komputer/laptop serta merespon arahan pimpinan dalam waktu paling lama 15 (lima belas) menit
                </div>
            </div>
        </div>
        <div class="footer-right">
            <div>Majalengka, {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('d F Y') }}</div>
            <div style="margin-top: 3px;">Ketua</div>
            <div class="qr-placeholder">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=BAWASLU-MAJALENGKA-JADWAL-{{ $year }}-{{ $month }}" width="60" height="60">
            </div>
            <div class="signature-name">DEDE ROSADA, S.H., S.Pd</div>
        </div>
        <div class="clearfix"></div>
    </div>
</body>
</html>
