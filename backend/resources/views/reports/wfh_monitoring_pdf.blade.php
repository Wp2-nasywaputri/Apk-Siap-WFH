<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Monitoring WFH</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h1 { font-size: 16px; margin: 0 0 8px 0; }
        .mb-8 { margin-bottom: 8px; }
        .mb-12 { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px; vertical-align: top; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>Laporan Monitoring WFH per Pegawai</h1>
    <div class="mb-8">Periode: {{ $payload['start_date'] }} s/d {{ $payload['end_date'] }}</div>
    <div class="mb-12">Pegawai: {{ $payload['employee']['name'] }} ({{ $payload['employee']['nip'] ?: '-' }})</div>

    <table class="mb-12">
        <tr><th>Total titik lokasi</th><td>{{ $payload['summary']['total_logs'] }}</td></tr>
        <tr><th>Jumlah sesi di luar radius rumah</th><td>{{ $payload['summary']['outside_segments'] }}</td></tr>
        <tr><th>Total durasi di luar radius rumah</th><td>{{ $payload['summary']['total_outside_minutes'] }} menit</td></tr>
        <tr><th>Jarak terjauh dari rumah</th><td>{{ $payload['summary']['max_distance_label'] }}</td></tr>
        <tr><th>Peringatan >2 KM</th><td>{{ $payload['summary']['warning_2km_count'] }}</td></tr>
        <tr><th>Pelanggaran >5 KM</th><td>{{ $payload['summary']['violation_5km_count'] }}</td></tr>
    </table>

    <h1 style="font-size:14px;">Sesi di Luar Radius Rumah</h1>
    <table class="mb-12">
        <thead>
        <tr>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>Durasi</th>
            <th>Jarak Max</th>
            <th>Keterangan Lokasi</th>
            <th>Level</th>
        </tr>
        </thead>
        <tbody>
        @forelse($payload['segments'] as $s)
            <tr>
                <td>{{ $s['start_datetime'] ?? '-' }}</td>
                <td>{{ $s['end_datetime'] ?? '-' }}</td>
                <td>{{ $s['duration_label'] ?? '-' }}</td>
                <td>{{ $s['max_distance_label'] ?? '-' }}</td>
                <td>{{ $s['nearest_place'] ?? '-' }}</td>
                <td>{{ $s['severity'] ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" style="text-align:center;">Tidak ada sesi di luar radius rumah</td></tr>
        @endforelse
        </tbody>
    </table>

    <h1 style="font-size:14px;">Semua Titik Lokasi</h1>
    <table>
        <thead>
        <tr>
            <th>Waktu</th>
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Jarak dari rumah</th>
            <th>Di luar radius?</th>
        </tr>
        </thead>
        <tbody>
        @forelse($payload['logs'] as $log)
            <tr>
                <td>{{ $log['datetime'] ?? '-' }}</td>
                <td>{{ $log['latitude'] }}</td>
                <td>{{ $log['longitude'] }}</td>
                <td>{{ $log['distance_label'] ?? '-' }}</td>
                <td>{{ !empty($log['outside_home_radius']) ? 'Ya' : 'Tidak' }}</td>
            </tr>
        @empty
            <tr><td colspan="5" style="text-align:center;">Tidak ada log lokasi</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
