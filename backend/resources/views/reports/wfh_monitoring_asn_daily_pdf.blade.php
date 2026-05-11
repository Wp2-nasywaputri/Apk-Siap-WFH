<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Monitoring WFH ASN</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        h1 { font-size: 12px; margin: 0; }
        .meta { margin: 4px 0 8px 0; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #777; padding: 3px 4px; vertical-align: top; }
        th { background: #f0f0f0; text-align: center; }
        td.num { text-align: right; }
        td.loc { word-wrap: break-word; white-space: normal; }
        .legend { margin-top: 8px; font-size: 9px; }
        .legend table { width: 100%; border-collapse: collapse; }
        .legend td { border: none; padding: 2px 0; }
    </style>
</head>
<body>
    <h1>Monitoring WFH ASN ({{ $date }})</h1>
    <div class="meta">Normal minimal DDR: {{ $minHomeMinutes }} menit (7.5 jam)</div>

    <table>
        <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 17%;">Nama</th>
            <th style="width: 6%;">DDR</th>
            <th style="width: 6%;">DLR</th>
            <th style="width: 6%;">DP</th>
            <th style="width: 6%;">KDR</th>
            <th style="width: 5%;">P2</th>
            <th style="width: 5%;">P5</th>
            <th style="width: 22%;">LIN</th>
            <th style="width: 22%;">LOUT</th>
        </tr>
        </thead>
        <tbody>
        @forelse($rows as $row)
            <tr>
                <td class="num">{{ $row['no'] }}</td>
                <td>{{ $row['name'] }}</td>
                <td class="num">{{ $row['ddr'] }}</td>
                <td class="num">{{ $row['dlr'] }}</td>
                <td class="num">{{ $row['dp'] }}</td>
                <td class="num">{{ $row['kdr'] }}</td>
                <td class="num">{{ $row['p2'] }}</td>
                <td class="num">{{ $row['p5'] }}</td>
                <td class="loc">{{ $row['lin'] }}</td>
                <td class="loc">{{ $row['lout'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10" style="text-align:center;">Tidak ada data monitoring WFH ASN pada tanggal ini.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="legend">
        <table>
            <tr>
                <td style="width: 50%;"><strong>DDR</strong>: Durasi Di Rumah (menit)</td>
                <td style="width: 50%;"><strong>DLR</strong>: Durasi Di Luar Rumah (menit)</td>
            </tr>
            <tr>
                <td><strong>DP</strong>: Durasi Di Perjalanan (menit)</td>
                <td><strong>KDR</strong>: Kekurangan Durasi Di Rumah dari {{ $minHomeMinutes }} menit</td>
            </tr>
            <tr>
                <td><strong>P2</strong>: Peringatan segmen &gt; 2 KM dari rumah</td>
                <td><strong>P5</strong>: Pelanggaran segmen &gt; 5 KM dari rumah</td>
            </tr>
            <tr>
                <td><strong>LIN</strong>: Lokasi Check-in</td>
                <td><strong>LOUT</strong>: Lokasi Check-out</td>
            </tr>
        </table>
    </div>
</body>
</html>

