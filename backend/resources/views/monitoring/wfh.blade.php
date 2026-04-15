@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Monitoring WFH</h1>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <label class="form-label">Tanggal</label>
            <input type="date" id="monitoring-date" class="form-control" value="{{ $date }}">
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary me-2" id="button-refresh">Tampilkan</button>
            <button class="btn btn-outline-secondary" id="button-reset-view">Reset View</button>
        </div>
    </div>

    <div class="row">
        <div class="col-md-9">
            <div id="map" style="width: 100%; height: 550px; border-radius: 8px; border: 1px solid #dee2e6;"></div>
        </div>
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-header">
                    Pegawai WFH (lokasi terakhir)
                </div>
                <div class="card-body p-2" style="max-height: 500px; overflow-y: auto;">
                    <ul class="list-group list-group-flush" id="employee-list"></ul>
                </div>
            </div>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        let map;
        let markersLayer;
        let pathLayer;

        function initMap() {
            map = L.map('map').setView([-2.5, 117.0], 5);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            markersLayer = L.layerGroup().addTo(map);
            pathLayer = L.layerGroup().addTo(map);
        }

        function loadData() {
            const date = document.getElementById('monitoring-date').value;
            const url = new URL("{{ route('monitoring.wfh.data') }}", window.location.origin);
            url.searchParams.set('date', date);

            fetch(url.toString(), {
                headers: {
                    'Accept': 'application/json'
                }
            })
                .then(r => r.json())
                .then(items => {
                    markersLayer.clearLayers();
                    const list = document.getElementById('employee-list');
                    list.innerHTML = '';

                    if (!items.length) {
                        list.innerHTML = '<li class="list-group-item">Tidak ada data lokasi untuk tanggal ini.</li>';
                        return;
                    }

                    const bounds = [];

                    items.forEach(item => {
                        const lat = item.latitude;
                        const lng = item.longitude;

                        if (lat === null || lng === null) {
                            return;
                        }

                        const marker = L.marker([lat, lng]).addTo(markersLayer);

                        let popupHtml = '<div style="min-width:180px">';
                        if (item.photo_url) {
                            popupHtml += '<div class="mb-2"><img src="' + item.photo_url + '" alt="" style="width:60px;height:60px;object-fit:cover;border-radius:50%;"></div>';
                        }
                        popupHtml += '<div><strong>' + item.name + '</strong></div>';
                        if (item.last_datetime) {
                            popupHtml += '<div><small>Lokasi terakhir: ' + item.last_datetime + '</small></div>';
                        }
                        popupHtml += '<button type="button" class="btn btn-sm btn-primary mt-2" onclick="showPath(' + item.id + ')">Lihat Pergerakan</button>';
                        popupHtml += '</div>';

                        marker.bindPopup(popupHtml);

                        marker.on('click', function () {
                            showPath(item.id);
                        });

                        bounds.push([lat, lng]);

                        const li = document.createElement('li');
                        li.className = 'list-group-item list-group-item-action';
                        li.textContent = item.name;
                        li.style.cursor = 'pointer';
                        li.onclick = function () {
                            map.setView([lat, lng], 16);
                            marker.openPopup();
                        };
                        list.appendChild(li);
                    });

                    if (bounds.length) {
                        map.fitBounds(bounds, {padding: [30, 30]});
                    }
                })
                .catch(() => {
                    alert('Gagal memuat data lokasi');
                });
        }

        function showPath(employeeId) {
            const date = document.getElementById('monitoring-date').value;
            const url = new URL("{{ route('monitoring.wfh.employee', ['employee' => '__ID__']) }}".replace('__ID__', employeeId), window.location.origin);
            url.searchParams.set('date', date);

            fetch(url.toString(), {
                headers: {
                    'Accept': 'application/json'
                }
            })
                .then(r => r.json())
                .then(data => {
                    pathLayer.clearLayers();

                    const points = data.logs.map(log => [log.latitude, log.longitude]);

                    if (!points.length) {
                        alert('Tidak ada jejak lokasi untuk pegawai ini pada tanggal tersebut.');
                        return;
                    }

                    const polyline = L.polyline(points, {color: 'blue'}).addTo(pathLayer);

                    if (data.home && data.home.latitude !== null && data.home.longitude !== null) {
                        L.marker([data.home.latitude, data.home.longitude], {
                            title: 'Lokasi Rumah'
                        }).addTo(pathLayer).bindPopup('Lokasi Rumah');
                    }

                    map.fitBounds(polyline.getBounds(), {padding: [40, 40]});
                })
                .catch(() => {
                    alert('Gagal memuat jejak lokasi pegawai');
                });
        }

        document.addEventListener('DOMContentLoaded', function () {
            initMap();
            loadData();

            document.getElementById('button-refresh').addEventListener('click', function () {
                loadData();
            });

            document.getElementById('button-reset-view').addEventListener('click', function () {
                map.setView([-2.5, 117.0], 5);
                pathLayer.clearLayers();
            });
        });
    </script>
@endsection

