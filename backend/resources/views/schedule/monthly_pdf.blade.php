<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Jadwal Kerja Bulanan</title>
    <style>
        @page {
            size: A4 portrait;
            margin-top: 2cm;
            margin-bottom: 2cm;
            margin-left: 1.5cm;
            margin-right: 1.5cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 5pt;
            color: #000;
            line-height: 1.1;
            margin: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 3mm;
        }
        .title {
            font-size: 9pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .subtitle {
            font-size: 7pt;
            font-weight: bold;
            margin-top: 1mm;
        }
        table {
            width: auto; /* Menggunakan auto agar sesuai dengan total lebar kolom */
            border-collapse: collapse;
            table-layout: fixed;
            border: 0.5pt solid #000;
            margin-left: auto;
            margin-right: auto;
        }
        th, td {
            border: 0.5pt solid #000;
            padding: 0;
            text-align: center;
            vertical-align: middle;
            overflow: hidden;
        }
        th {
            background-color: #fff;
            font-weight: bold;
            height: 10mm; /* Tinggi baris header ditingkatkan */
        }
        .no-col { width: 5mm !important; font-size: 6pt; }
        .name-col { 
            width: 50mm !important; 
            text-align: left; 
            padding-left: 1mm; 
            font-size: 7pt; 
            white-space: normal;
            word-break: break-word;
        }
        .day-col { 
            width: 3.5mm !important; 
            font-size: 6pt; 
        }
        
        /* Baris data diperbesar */
        tbody td {
            height: 6mm;
        }
        
        /* Warna sesuai gambar */
        .bg-wfo { background-color: #38761d !important; } /* Hijau Tua */
        .bg-wfh { background-color: #ffff00 !important; } /* Kuning */
        .bg-libur { background-color: #ff0000 !important; } /* Merah */
        .bg-tbl { background-color: #0000ff !important; color: #fff !important; } /* Biru */

        .legend {
            margin-top: 2mm;
            font-size: 7pt; /* Ukuran font legend dinaikkan */
            margin-left: 0;
            padding-left: 0;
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
            padding-left: 0; /* Pastikan sejajar dengan margin kiri */
        }
        .footer-right {
            float: right;
            width: 35%;
            text-align: center;
            font-size: 9pt; /* Ukuran font tanggal dan jabatan dinaikkan 2pt (dari 7pt ke 9pt) */
        }
        .signature-image {
            display: block;
            width: 65px;
            height: auto;
            margin: 2mm auto;
        }
        .signature-name {
            font-weight: bold;
            margin-top: 1mm;
            font-size: 10pt; /* Nama juga disesuaikan (naik 2pt) */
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
        <thead>
            <!-- Hidden row to force column widths -->
            <tr style="height: 0; line-height: 0; visibility: hidden;">
                <th style="width: 5mm; padding: 0; border: none; height: 0;"></th>
                <th style="width: 50mm; padding: 0; border: none; height: 0;"></th>
                @foreach($days as $d)
                    <th style="width: 3.5mm; padding: 0; border: none; height: 0;"></th>
                @endforeach
            </tr>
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
