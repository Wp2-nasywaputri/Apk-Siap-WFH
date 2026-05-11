@extends('layouts.app')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
        $selfEmployeeId = optional($employees->first())->id;
    @endphp
    <h1 class="h4 mb-3">Laporan Monitoring WFH per Pegawai</h1>

    @if($isAdmin)
        <div class="card mb-3">
            <div class="card-body">
                <form class="row g-2 align-items-end" onsubmit="return false;">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal (Rekap ASN)</label>
                        <input type="date" id="asnDailyDate" class="form-control" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-2">
                        <a href="#" id="asnDailyPdfBtn" class="btn btn-outline-danger w-100">PDF ASN</a>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form id="wfhFilterForm" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="filterStartDate" value="{{ $startDate }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date" name="end_date" id="filterEndDate" value="{{ $endDate }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pegawai</label>
                    @if($isAdmin)
                        <select name="employee_id" id="filterEmployee" class="form-select">
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->nip }})</option>
                            @endforeach
                        </select>
                    @else
                        <input type="hidden" name="employee_id" id="filterEmployee" value="{{ $selfEmployeeId }}">
                        <input type="text" class="form-control" value="{{ optional($employees->first())->name ?? '-' }}" disabled>
                    @endif
                </div>
                <div class="col-md-1">
                    <button type="button" id="btnLoad" class="btn btn-primary w-100">Tampilkan</button>
                </div>
                <div class="col-md-1">
                    <a href="#" id="btnPdf" class="btn btn-outline-danger w-100">PDF</a>
                </div>
                <div class="col-md-1">
                    <a href="#" id="btnExcel" class="btn btn-outline-success w-100">Excel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">Peta Pergerakan WFH</h5>
            <div id="report-map" style="width: 100%; height: 500px; border-radius: 8px; border: 1px solid #dee2e6;"></div>
        </div>
    </div>

    @if($isAdmin)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Ranking Pelanggaran Harian</h5>
                <div class="row g-2 align-items-end mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Ranking</label>
                        <input type="date" id="rankingDate" class="form-control" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="btnLoadRanking" class="btn btn-secondary w-100">Tampilkan Ranking</button>
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="btnRankingToday" class="btn btn-outline-secondary w-100">Ranking Hari Ini</button>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Bulan (Export Bulanan)</label>
                        <input type="month" id="monthlyMonth" class="form-control" value="{{ substr($endDate, 0, 7) }}">
                    </div>
                    <div class="col-md-2">
                        <a href="#" id="btnMonthlyExcel" class="btn btn-outline-success w-100">Export Bulanan</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0" id="rankingTable">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Titik &gt;50m</th>
                            <th>Peringatan &gt;2km</th>
                            <th>Pelanggaran &gt;5km</th>
                            <th>Jarak Max</th>
                            <th>Ketaatan WFH (%)</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr><td colspan="8" class="text-center text-muted">Belum ada data</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-2 text-end">
                    <a href="#" id="btnRankingExcel" class="btn btn-sm btn-outline-success">Export Ranking (Excel)</a>
                </div>
            </div>
        </div>
    @endif

    <div id="summaryBox" class="card mb-3 d-none">
        <div class="card-body">
            <h5 class="card-title mb-2" id="summaryTitle"></h5>
            <p class="mb-1"><strong>Total titik lokasi:</strong> <span id="sumTotalLogs">-</span></p>
            <p class="mb-1"><strong>Jumlah sesi di luar radius rumah (&gt;50 m):</strong> <span id="sumSegments">-</span></p>
            <p class="mb-1"><strong>Total durasi di luar radius rumah:</strong> <span id="sumDuration">-</span></p>
            <p class="mb-1"><strong>Jarak terjauh dari rumah:</strong> <span id="sumMaxDistance">-</span></p>
            <p class="mb-1"><strong>Peringatan (&gt;2 KM):</strong> <span id="sumWarn2km">-</span></p>
            <p class="mb-1"><strong>Pelanggaran (&gt;5 KM):</strong> <span id="sumViol5km">-</span></p>
            <hr class="my-2">
            <p class="mb-1"><strong>Durasi di rumah (WFH):</strong> <span id="sumHomeStay">-</span> menit</p>
            <p class="mb-1"><strong>Durasi diam di lokasi lain:</strong> <span id="sumOtherStay">-</span> menit</p>
            <p class="mb-1"><strong>Durasi perjalanan:</strong> <span id="sumTravel">-</span> menit</p>
            <p class="mb-1"><strong>Total di luar rumah:</strong> <span id="sumOutsideTotal">-</span> menit (termasuk perjalanan)</p>
            <p class="mb-1"><strong>Dianggap istirahat yang diperbolehkan:</strong> <span id="sumOutsideBreak">-</span> menit</p>
            <p class="mb-1"><strong>Pelanggaran di luar lokasi WFH:</strong> <span id="sumOutsideViolation">-</span> menit</p>
            <p class="mb-1">
                <strong>Persentase ketaatan disiplin WFH:</strong>
                <span id="sumObedienceBadge" class="badge rounded-pill" style="font-size: 0.9rem; background-color: #6c757d; color: #fff;">
                    <span id="sumObedience">-</span>%
                </span>
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Sesi di Luar Radius Rumah</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0" id="segmentsTable">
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
                            <tr><td colspan="6" class="text-center text-muted">Belum ada data</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Semua Titik Lokasi</h5>
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-sm table-bordered mb-0" id="logsTable">
                            <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Lat,Lng</th>
                                <th>Jarak dari rumah</th>
                                <th>Di luar radius?</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        const isAdminUser = @json((bool) $isAdmin);
        let reportMap;
        let reportPathLayer;
        let reportMarkerLayer;

        function initMap() {
            reportMap = L.map('report-map').setView([-2.5, 117.0], 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(reportMap);
            reportPathLayer = L.layerGroup().addTo(reportMap);
            reportMarkerLayer = L.layerGroup().addTo(reportMap);
        }

        function circleIcon(color) {
            return L.divIcon({
                className: '',
                html: `<div style="width:16px;height:16px;border-radius:50%;background:${color};border:2px solid white;box-shadow:0 0 3px rgba(0,0,0,.6);"></div>`,
                iconSize: [16, 16],
                iconAnchor: [8, 8]
            });
        }

        function updateExportLinks(startDate, endDate, empId) {
            document.getElementById('btnPdf').href =
                '{{ route('monitoring.wfh.report.pdf') }}?start_date=' + encodeURIComponent(startDate) + '&end_date=' + encodeURIComponent(endDate) + '&employee_id=' + encodeURIComponent(empId);
            document.getElementById('btnExcel').href =
                '{{ route('monitoring.wfh.report.excel') }}?start_date=' + encodeURIComponent(startDate) + '&end_date=' + encodeURIComponent(endDate) + '&employee_id=' + encodeURIComponent(empId);
        }

        function updateAsnDailyPdfLink() {
            const el = document.getElementById('asnDailyDate');
            const btn = document.getElementById('asnDailyPdfBtn');
            if (!el || !btn) return;
            const date = el.value;
            btn.href = '{{ route('monitoring.wfh.report.asn_daily.pdf') }}?date=' + encodeURIComponent(date);
        }

        function updateMonthlyExportLink() {
            const month = document.getElementById('monthlyMonth').value;
            document.getElementById('btnMonthlyExcel').href =
                '{{ route('monitoring.wfh.report.monthly.excel') }}?month=' + encodeURIComponent(month);
        }

        function updateRankingExcelLink() {
            const date = document.getElementById('rankingDate').value;
            document.getElementById('btnRankingExcel').href =
                '{{ route('monitoring.wfh.report.ranking.excel') }}?date=' + encodeURIComponent(date);
        }

        function renderMap(data) {
            reportPathLayer.clearLayers();
            reportMarkerLayer.clearLayers();

            const points = data.logs.map(l => [l.latitude, l.longitude]);
            if (!points.length) {
                reportMap.setView([-2.5, 117.0], 5);
                return;
            }

            const polyline = L.polyline(points, {color: '#0d6efd', weight: 4}).addTo(reportPathLayer);

            if (data.home && data.home.latitude !== null && data.home.longitude !== null) {
                L.marker([data.home.latitude, data.home.longitude], {icon: circleIcon('#198754')})
                    .addTo(reportMarkerLayer)
                    .bindPopup('Lokasi Rumah');
                L.circle([data.home.latitude, data.home.longitude], {
                    radius: data.summary.radius_meters || 50,
                    color: '#198754',
                    fillColor: '#198754',
                    fillOpacity: 0.08
                }).addTo(reportMarkerLayer);
            }

            data.logs.forEach(l => {
                let color = '#6c757d';
                if (l.distance_meters !== null && l.distance_meters > 5000) {
                    color = '#dc3545';
                } else if (l.distance_meters !== null && l.distance_meters > 2000) {
                    color = '#fd7e14';
                } else if (l.outside_home_radius) {
                    color = '#ffc107';
                }

                L.marker([l.latitude, l.longitude], {icon: circleIcon(color)})
                    .addTo(reportMarkerLayer)
                    .bindPopup(
                        `<strong>${l.datetime || '-'}</strong><br>` +
                        `Jarak: ${l.distance_label || '-'}<br>` +
                        `Status: ${l.distance_meters !== null && l.distance_meters > 5000 ? 'Pelanggaran >5 KM' : (l.distance_meters !== null && l.distance_meters > 2000 ? 'Peringatan >2 KM' : (l.outside_home_radius ? 'Di luar radius rumah' : 'Dalam radius rumah'))}`
                    );
            });

            reportMap.fitBounds(polyline.getBounds(), {padding: [30, 30]});
        }

        document.getElementById('btnLoad').addEventListener('click', function () {
            const startDate = document.getElementById('filterStartDate').value;
            const endDate = document.getElementById('filterEndDate').value || startDate;
            const empId = document.getElementById('filterEmployee').value;
            updateExportLinks(startDate, endDate, empId);

            const url = '{{ route('monitoring.wfh.report.data') }}?start_date=' + encodeURIComponent(startDate) + '&end_date=' + encodeURIComponent(endDate) + '&employee_id=' + encodeURIComponent(empId);

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            }).then(res => res.json())
                .then(data => renderReport(data))
                .catch(err => {
                    console.error(err);
                    alert('Gagal memuat data monitoring WFH.');
                });
        });

        function renderReport(data) {
            document.getElementById('summaryBox').classList.remove('d-none');
            const period = data.start_date === data.end_date
                ? data.start_date
                : (data.start_date + ' s/d ' + data.end_date);
            document.getElementById('summaryTitle').textContent =
                data.employee.name + ' (' + (data.employee.nip || '-') + ') - ' + period;

            document.getElementById('sumTotalLogs').textContent = data.summary.total_logs;
            document.getElementById('sumSegments').textContent = data.summary.outside_segments;
            document.getElementById('sumDuration').textContent = data.summary.total_outside_minutes + ' menit';
            document.getElementById('sumMaxDistance').textContent = data.summary.max_distance_label;
            document.getElementById('sumWarn2km').textContent = data.summary.warning_2km_count;
            document.getElementById('sumViol5km').textContent = data.summary.violation_5km_count;
            document.getElementById('sumHomeStay').textContent = (data.summary.home_stay_minutes ?? '-');
            document.getElementById('sumOtherStay').textContent = (data.summary.other_stay_minutes ?? '-');
            document.getElementById('sumTravel').textContent = (data.summary.travel_minutes ?? '-');
            document.getElementById('sumOutsideTotal').textContent = (data.summary.outside_total_minutes ?? '-');
            document.getElementById('sumOutsideBreak').textContent = (data.summary.outside_allowed_break_minutes ?? '-');
            document.getElementById('sumOutsideViolation').textContent = (data.summary.outside_violation_minutes ?? '-');

            const obedience = data.summary.obedience_percent ?? null;
            const obedienceSpan = document.getElementById('sumObedience');
            const obedienceBadge = document.getElementById('sumObedienceBadge');
            if (obedience === null) {
                obedienceSpan.textContent = '-';
                obedienceBadge.style.backgroundColor = '#6c757d';
            } else {
                obedienceSpan.textContent = obedience;
                if (obedience > 90) {
                    obedienceBadge.style.backgroundColor = '#198754'; // hijau
                } else if (obedience >= 80) {
                    obedienceBadge.style.backgroundColor = '#ffc107'; // kuning
                } else {
                    obedienceBadge.style.backgroundColor = '#dc3545'; // merah
                }
            }

            const segBody = document.querySelector('#segmentsTable tbody');
            segBody.innerHTML = '';
            if (!data.segments.length) {
                segBody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Tidak ada sesi di luar radius rumah</td></tr>';
            } else {
                data.segments.forEach(s => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${s.start_datetime || '-'}</td>
                        <td>${s.end_datetime || '-'}</td>
                        <td>${s.duration_label || '-'}</td>
                        <td>${s.max_distance_label || '-'}</td>
                        <td>${s.nearest_place || '-'}</td>
                        <td>${s.severity || '-'}</td>
                    `;
                    segBody.appendChild(tr);
                });
            }

            const logBody = document.querySelector('#logsTable tbody');
            logBody.innerHTML = '';
            if (!data.logs.length) {
                logBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted">Tidak ada log lokasi</td></tr>';
            } else {
                data.logs.forEach(l => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${l.datetime || '-'}</td>
                        <td>${l.latitude.toFixed(5)}, ${l.longitude.toFixed(5)}</td>
                        <td>${l.distance_label || '-'}</td>
                        <td>${l.outside_home_radius ? 'Ya' : 'Tidak'}</td>
                    `;
                    logBody.appendChild(tr);
                });
            }

            renderMap(data);
        }

        document.addEventListener('DOMContentLoaded', function () {
            initMap();
            const startDate = document.getElementById('filterStartDate').value;
            const endDate = document.getElementById('filterEndDate').value || startDate;
            const empId = document.getElementById('filterEmployee').value;
            updateExportLinks(startDate, endDate, empId);

            if (isAdminUser) {
                updateMonthlyExportLink();
                updateRankingExcelLink();
                updateAsnDailyPdfLink();

                document.getElementById('monthlyMonth').addEventListener('change', updateMonthlyExportLink);
                document.getElementById('rankingDate').addEventListener('change', updateRankingExcelLink);
                const asnDate = document.getElementById('asnDailyDate');
                if (asnDate) {
                    asnDate.addEventListener('change', updateAsnDailyPdfLink);
                }

                function loadRankingForCurrentDate() {
                    const date = document.getElementById('rankingDate').value;
                    const url = '{{ route('monitoring.wfh.report.ranking') }}?date=' + encodeURIComponent(date);

                    fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    }).then(res => res.json())
                        .then(data => {
                            updateRankingExcelLink();
                            const tbody = document.querySelector('#rankingTable tbody');
                            tbody.innerHTML = '';
                            if (!data.ranking.length) {
                                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">Tidak ada data pelanggaran pada tanggal ini</td></tr>';
                                return;
                            }
                            data.ranking.forEach((item, index) => {
                                const tr = document.createElement('tr');
                                tr.innerHTML = `
                                    <td>${index + 1}</td>
                                    <td>${item.name}</td>
                                    <td>${item.nip || '-'}</td>
                                    <td>${item.outside_50m_count}</td>
                                    <td>${item.warning_2km_count}</td>
                                    <td>${item.violation_5km_count}</td>
                                    <td>${item.max_distance_label}</td>
                                    <td>
                                        <span class="badge rounded-pill" style="
                                            ${item.obedience_percent > 90 ? 'background-color:#198754;' :
                                               (item.obedience_percent >= 80 ? 'background-color:#ffc107;color:#000;' :
                                                'background-color:#dc3545;')}
                                            ">
                                            ${item.obedience_percent != null ? item.obedience_percent : '-'}
                                        </span>
                                    </td>
                                `;
                                tbody.appendChild(tr);
                            });
                        })
                        .catch(err => {
                            console.error(err);
                            alert('Gagal memuat ranking pelanggaran.');
                        });
                }

                document.getElementById('btnLoadRanking').addEventListener('click', function () {
                    loadRankingForCurrentDate();
                });

                document.getElementById('btnRankingToday').addEventListener('click', function () {
                    const now = new Date();
                    const year = now.getFullYear();
                    const month = String(now.getMonth() + 1).padStart(2, '0');
                    const day = String(now.getDate()).padStart(2, '0');
                    const today = year + '-' + month + '-' + day;
                    document.getElementById('rankingDate').value = today;
                    loadRankingForCurrentDate();
                });
            }
        });
    </script>
@endsection
