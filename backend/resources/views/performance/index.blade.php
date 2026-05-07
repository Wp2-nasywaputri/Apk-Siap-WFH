@extends('layouts.app')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
    @endphp

    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h1 class="h4 mb-1">Dashboard Absensi</h1>
            <div class="text-muted" style="font-size: 0.9rem;">Ringkasan harian, tren, dan rekap performance</div>
        </div>
        @if($isAdmin)
            <div class="d-flex gap-2 flex-wrap justify-content-end">
                <a href="{{ route('attendances.index', ['from' => now()->toDateString(), 'to' => now()->toDateString()]) }}" class="btn btn-sm btn-outline-primary">Rekap Hari Ini</a>
                <a href="{{ route('reports.wfh_daily.pdf', ['date' => now()->toDateString()]) }}" class="btn btn-sm btn-outline-danger">WFH Harian PDF</a>
                <a href="{{ route('reports.wfh_daily.excel', ['date' => now()->toDateString()]) }}" class="btn btn-sm btn-outline-success">WFH Harian Excel</a>
                <a href="{{ route('settings.performance') }}" class="btn btn-sm btn-outline-secondary">Pengaturan</a>
            </div>
        @endif
    </div>

    <style>
        :root {
            --dash-bg: #f5f7fb;
            --dash-card: #ffffff;
            --dash-text: #0f172a;
            --dash-muted: #64748b;
            --dash-border: rgba(15, 23, 42, 0.08);
            --dash-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            --dash-primary: #1f8ef1;
            --dash-cyan: #00c1d4;
            --dash-teal: #10b981;
            --dash-warn: #f59e0b;
            --dash-gray: #94a3b8;
        }

        .dash-surface {
            border-radius: 18px;
            background: radial-gradient(1200px 420px at 20% 0%, rgba(31, 142, 241, 0.12), transparent 60%),
            radial-gradient(900px 340px at 100% 30%, rgba(0, 193, 212, 0.14), transparent 55%),
            linear-gradient(180deg, rgba(255, 255, 255, 0.4), rgba(255, 255, 255, 0));
            border: 1px solid rgba(255, 255, 255, 0.55);
            padding: 14px;
        }

        .dash-card {
            border: 1px solid var(--dash-border);
            border-radius: 18px;
            background: var(--dash-card);
            box-shadow: var(--dash-shadow);
        }

        .kpi-card { border: 1px solid var(--dash-border); border-radius: 18px; box-shadow: var(--dash-shadow); overflow: hidden; background: var(--dash-card); }
        .kpi-card .card-body { position: relative; overflow: hidden; }
        .kpi-grad { border: 0; color: rgba(255, 255, 255, 0.92); }
        .kpi-grad .kpi-label { color: rgba(255, 255, 255, 0.82); }
        .kpi-grad .kpi-value { color: #ffffff; }
        .kpi-grad .muted-mini { color: rgba(255, 255, 255, 0.78); }
        .kpi-grad a { color: rgba(255, 255, 255, 0.92); }
        .kpi-grad a:hover { color: #ffffff; }
        .kpi-grad .kpi-icon { background: rgba(255, 255, 255, 0.16); box-shadow: none; }

        .kpi-grad.kpi-primary { background: radial-gradient(120px 80px at 20% 0%, rgba(255,255,255,0.22), transparent 60%), linear-gradient(135deg, #1f8ef1, #6aa8ff); }
        .kpi-grad.kpi-success { background: radial-gradient(120px 80px at 20% 0%, rgba(255,255,255,0.22), transparent 60%), linear-gradient(135deg, #10b981, #22c55e); }
        .kpi-grad.kpi-warn { background: radial-gradient(120px 80px at 20% 0%, rgba(255,255,255,0.22), transparent 60%), linear-gradient(135deg, #f59e0b, #fb7185); }
        .kpi-grad.kpi-gray { background: radial-gradient(120px 80px at 20% 0%, rgba(255,255,255,0.22), transparent 60%), linear-gradient(135deg, #64748b, #94a3b8); }
        .kpi-grad.kpi-cyan { background: radial-gradient(120px 80px at 20% 0%, rgba(255,255,255,0.22), transparent 60%), linear-gradient(135deg, #00c1d4, #22d3ee); }
        .kpi-grad.kpi-danger { background: radial-gradient(120px 80px at 20% 0%, rgba(255,255,255,0.22), transparent 60%), linear-gradient(135deg, #ef4444, #f97316); }

        .kpi-spark {
            position: absolute;
            left: 0;
            right: 0;
            bottom: -6px;
            height: 44px;
            opacity: 0.95;
            pointer-events: none;
        }
        .kpi-spark svg { width: 100%; height: 100%; display: block; }
        .kpi-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-size: 0.72rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.92);
        }
        .kpi-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .kpi-label { font-size: 0.78rem; color: var(--dash-muted); }
        .kpi-value { font-size: 1.55rem; font-weight: 800; color: var(--dash-text); letter-spacing: -0.02em; }
        .kpi-icon { width: 36px; height: 36px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; color: white; box-shadow: 0 10px 22px rgba(2, 6, 23, 0.12); }
        .kpi-icon svg { width: 18px; height: 18px; display: block; }
        .kpi-icon.primary { background: linear-gradient(135deg, var(--dash-primary), #6aa8ff); }
        .kpi-icon.success { background: linear-gradient(135deg, var(--dash-teal), #22c55e); }
        .kpi-icon.warn { background: linear-gradient(135deg, var(--dash-warn), #fb7185); }
        .kpi-icon.gray { background: linear-gradient(135deg, var(--dash-gray), #cbd5e1); }
        .kpi-icon.cyan { background: linear-gradient(135deg, var(--dash-cyan), #22d3ee); }

        .muted-mini { font-size: 0.78rem; color: var(--dash-muted); }
        .svg-legend { display: flex; gap: 10px; flex-wrap: wrap; }
        .svg-dot { display: inline-flex; align-items: center; gap: 6px; font-size: 0.8rem; color: #334155; }
        .svg-dot i { width: 10px; height: 10px; border-radius: 999px; display: inline-block; }
        .chart-wrap { border-radius: 16px; background: linear-gradient(180deg, rgba(31, 142, 241, 0.06), rgba(31, 142, 241, 0)); border: 1px solid rgba(15, 23, 42, 0.06); padding: 10px; }
        .chip { display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border-radius: 999px; background: rgba(31, 142, 241, 0.08); color: #1d4ed8; font-size: 0.78rem; font-weight: 600; }
    </style>

    <div class="dash-surface mb-3">
    <div class="row g-3">
        @php
            $miniTrend = data_get($dashboard, 'trend', []);
            $miniMake = function (array $values, int $w = 120, int $h = 36) {
                $n = count($values);
                if ($n <= 1) {
                    return '';
                }
                $max = max(1, max($values));
                $points = [];
                for ($i = 0; $i < $n; $i++) {
                    $x = ($w / ($n - 1)) * $i;
                    $y = $h - (($values[$i] / $max) * ($h - 6)) - 3;
                    $points[] = round($x, 2) . ',' . round($y, 2);
                }
                return implode(' ', $points);
            };

            $miniPresentTotal = [];
            $miniLate = [];
            $miniAbsent = [];
            $miniWfh = [];
            foreach ($miniTrend as $d) {
                $p = (int) (($d['present'] ?? 0) + ($d['late'] ?? 0));
                $miniPresentTotal[] = $p;
                $miniLate[] = (int) ($d['late'] ?? 0);
                $miniAbsent[] = (int) ($d['absent'] ?? 0);
                $miniWfh[] = (int) ($d['wfh'] ?? 0);
            }

            $ptsPresent = $miniMake($miniPresentTotal);
            $ptsLate = $miniMake($miniLate);
            $ptsAbsent = $miniMake($miniAbsent);
            $ptsWfh = $miniMake($miniWfh);
        @endphp

        <div class="col-md-2 col-6">
            <div class="card kpi-card kpi-grad kpi-primary">
                <div class="card-body">
                    <div class="kpi-top">
                        <div class="kpi-label secret-trigger" style="cursor: pointer; user-select: none;">Total Pegawai</div>
                        <span class="kpi-icon">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M16 11c1.66 0 3-1.57 3-3.5S17.66 4 16 4s-3 1.57-3 3.5S14.34 11 16 11ZM8 11c1.66 0 3-1.57 3-3.5S9.66 4 8 4 5 5.57 5 7.5 6.34 11 8 11Zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5C15 14.17 10.33 13 8 13Zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5Z" fill="currentColor"/></svg>
                        </span>
                    </div>
                    <div class="kpi-value">{{ $summary['total_employees'] ?? 0 }}</div>
                    <div class="kpi-spark">
                        <svg viewBox="0 0 120 36" preserveAspectRatio="none">
                            <path d="M0 36 C 24 24, 44 30, 60 20 C 78 10, 96 22, 120 10 L120 36 Z" fill="rgba(255,255,255,0.22)"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card kpi-grad kpi-success">
                <div class="card-body">
                    <div class="kpi-top">
                        <div class="kpi-label">Hadir Hari Ini</div>
                        <span class="kpi-icon">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M9 16.2 4.8 12 3.4 13.4 9 19 21 7 19.6 5.6 9 16.2Z" fill="currentColor"/></svg>
                        </span>
                    </div>
                    <div class="d-flex align-items-end justify-content-between gap-2">
                        <div class="kpi-value">{{ $summary['present_today'] ?? 0 }}</div>
                        @if(!empty($ptsPresent))
                            <span class="kpi-badge">{{ $dashboard['range_days'] }} hari</span>
                        @endif
                    </div>
                    @if(!empty($ptsPresent))
                        <div class="kpi-spark">
                            <svg viewBox="0 0 120 36" preserveAspectRatio="none">
                                <polyline points="{{ $ptsPresent }}" fill="none" stroke="rgba(255,255,255,0.95)" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></polyline>
                                <polyline points="{{ $ptsPresent }} 120,36 0,36" fill="rgba(255,255,255,0.18)" stroke="none"></polyline>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card kpi-grad kpi-warn">
                <div class="card-body">
                    <div class="kpi-top">
                        <div class="kpi-label">Terlambat Hari Ini</div>
                        <span class="kpi-icon">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 11h-5V6h2v5h3v2Zm-1-9a8 8 0 1 1 0 16 8 8 0 0 1 0-16Z" fill="currentColor"/></svg>
                        </span>
                    </div>
                    <div class="d-flex align-items-end justify-content-between gap-2">
                        <div class="kpi-value">{{ $summary['late_today'] ?? 0 }}</div>
                        @if(!empty($ptsLate))
                            <span class="kpi-badge">{{ $dashboard['range_days'] }} hari</span>
                        @endif
                    </div>
                    @if(!empty($ptsLate))
                        <div class="kpi-spark">
                            <svg viewBox="0 0 120 36" preserveAspectRatio="none">
                                <polyline points="{{ $ptsLate }}" fill="none" stroke="rgba(255,255,255,0.95)" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></polyline>
                                <polyline points="{{ $ptsLate }} 120,36 0,36" fill="rgba(255,255,255,0.18)" stroke="none"></polyline>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card kpi-grad kpi-gray">
                <div class="card-body">
                    <div class="kpi-top">
                        <div class="kpi-label">Belum Hadir (Workday)</div>
                        <span class="kpi-icon">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 22a10 10 0 1 1 0-20 10 10 0 0 1 0 20Zm0-2a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm-1-9h2v5h-2v-5Zm0-4h2v2h-2V7Z" fill="currentColor"/></svg>
                        </span>
                    </div>
                    <div class="d-flex align-items-end justify-content-between gap-2">
                        <div class="kpi-value">{{ $summary['absent_today'] ?? 0 }}</div>
                        @if(!empty($ptsAbsent))
                            <span class="kpi-badge">{{ $dashboard['range_days'] }} hari</span>
                        @endif
                    </div>
                    @if(!empty($ptsAbsent))
                        <div class="kpi-spark">
                            <svg viewBox="0 0 120 36" preserveAspectRatio="none">
                                <polyline points="{{ $ptsAbsent }}" fill="none" stroke="rgba(255,255,255,0.95)" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></polyline>
                                <polyline points="{{ $ptsAbsent }} 120,36 0,36" fill="rgba(255,255,255,0.18)" stroke="none"></polyline>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card kpi-grad kpi-cyan">
                <div class="card-body">
                    <div class="kpi-top">
                        <div class="kpi-label">WFH Hari Ini</div>
                        <span class="kpi-icon">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M21 16V8a2 2 0 0 0-2-2h-7l-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2Zm-2 0H5V6h4.17l2 2H19v8Z" fill="currentColor"/></svg>
                        </span>
                    </div>
                    <div class="d-flex align-items-end justify-content-between gap-2">
                        <div class="kpi-value">{{ data_get($dashboard, 'kpi.wfh_today', 0) }}</div>
                        @if(!empty($ptsWfh))
                            <span class="kpi-badge">{{ $dashboard['range_days'] }} hari</span>
                        @endif
                    </div>
                    <div class="muted-mini">Jadwal WFH atau absen mobile</div>
                    @if(!empty($ptsWfh))
                        <div class="kpi-spark">
                            <svg viewBox="0 0 120 36" preserveAspectRatio="none">
                                <polyline points="{{ $ptsWfh }}" fill="none" stroke="rgba(255,255,255,0.95)" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"></polyline>
                                <polyline points="{{ $ptsWfh }} 120,36 0,36" fill="rgba(255,255,255,0.18)" stroke="none"></polyline>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-2 col-6">
            <div class="card kpi-card kpi-grad kpi-danger">
                <div class="card-body">
                    <div class="kpi-top">
                        <div class="kpi-label">Koreksi Pending</div>
                        <span class="kpi-icon">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Zm1 7V3.5L19.5 9H15ZM8 13h8v2H8v-2Zm0 4h8v2H8v-2Zm0-8h5v2H8V9Z" fill="currentColor"/></svg>
                        </span>
                    </div>
                    <div class="kpi-value">{{ data_get($dashboard, 'kpi.pending_corrections', 0) }}</div>
                    <div class="muted-mini">
                        <a href="{{ route('leaves.index') }}" class="text-decoration-none">Buka Izin & Koreksi</a>
                    </div>
                    <div class="kpi-spark">
                        <svg viewBox="0 0 120 36" preserveAspectRatio="none">
                            <path d="M0 28 C 22 18, 38 22, 56 12 C 74 2, 96 14, 120 6 L120 36 L0 36 Z" fill="rgba(255,255,255,0.18)"></path>
                            <path d="M0 28 C 22 18, 38 22, 56 12 C 74 2, 96 14, 120 6" fill="none" stroke="rgba(255,255,255,0.95)" stroke-width="2.25" stroke-linecap="round"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div></div>

    @if(!empty($dashboard))
        <div class="row g-3 mb-3">
            <div class="col-lg-8">
                <div class="dash-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <div>
                                <div class="fw-semibold d-flex align-items-center gap-2 flex-wrap">
                                    <span>Tren {{ $dashboard['range_days'] }} Hari Terakhir</span>
                                    <span class="chip">Klik bar untuk buka rekap harian</span>
                                </div>
                                <div class="text-muted" style="font-size:0.85rem;">Stack: hadir/terlambat/belum hadir | Garis: jumlah WFH</div>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                                <form method="get" class="d-flex align-items-center gap-1">
                                    <input type="hidden" name="year" value="{{ $year }}">
                                    <input type="hidden" name="month" value="{{ $month }}">
                                    @if(!empty($employeeId))
                                        <input type="hidden" name="employee_id" value="{{ $employeeId }}">
                                    @endif
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Range hari">
                                        <button type="submit" name="range_days" value="7" class="btn btn-outline-secondary @if(($dashboard['range_days'] ?? 14) == 7) active @endif">7 hari</button>
                                        <button type="submit" name="range_days" value="14" class="btn btn-outline-secondary @if(($dashboard['range_days'] ?? 14) == 14) active @endif">14 hari</button>
                                        <button type="submit" name="range_days" value="30" class="btn btn-outline-secondary @if(($dashboard['range_days'] ?? 14) == 30) active @endif">30 hari</button>
                                    </div>
                                </form>
                                <div class="svg-legend">
                                    <span class="svg-dot"><i style="background:#198754;"></i> Hadir</span>
                                    <span class="svg-dot"><i style="background:#fd7e14;"></i> Terlambat</span>
                                    <span class="svg-dot"><i style="background:#adb5bd;"></i> Belum Hadir</span>
                                    <span class="svg-dot"><i style="background:#0d6efd;"></i> WFH</span>
                                </div>
                            </div>
                        </div>

                        @php
                            $trend = $dashboard['trend'] ?? [];
                            $count = count($trend);
                            $w = 1000;
                            $h = 260;
                            $padX = 34;
                            $padTop = 18;
                            $padBottom = 44;
                            $chartH = $h - $padTop - $padBottom;
                            $gap = 6;
                            $barW = $count > 0 ? (($w - ($padX * 2) - ($gap * ($count - 1))) / $count) : 0;
                            $maxVal = max(1, (int) ($dashboard['chart_max'] ?? 1));
                        @endphp

                        <div class="chart-wrap w-100" style="overflow-x:auto;">
                            <svg viewBox="0 0 {{ $w }} {{ $h }}" style="min-width: 680px; width:100%; height: 260px;">
                                <defs>
                                    <linearGradient id="gradAbsent" x1="0" x2="0" y1="0" y2="1">
                                        <stop offset="0%" stop-color="#cbd5e1"></stop>
                                        <stop offset="100%" stop-color="#e2e8f0"></stop>
                                    </linearGradient>
                                    <linearGradient id="gradPresent" x1="0" x2="0" y1="0" y2="1">
                                        <stop offset="0%" stop-color="#34d399"></stop>
                                        <stop offset="100%" stop-color="#10b981"></stop>
                                    </linearGradient>
                                    <linearGradient id="gradLate" x1="0" x2="0" y1="0" y2="1">
                                        <stop offset="0%" stop-color="#fbbf24"></stop>
                                        <stop offset="100%" stop-color="#f59e0b"></stop>
                                    </linearGradient>
                                    <filter id="softShadow" x="-20%" y="-20%" width="140%" height="140%">
                                        <feDropShadow dx="0" dy="6" stdDeviation="6" flood-color="#0f172a" flood-opacity="0.12"></feDropShadow>
                                    </filter>
                                </defs>

                                @for($i = 0; $i <= 4; $i++)
                                    @php $y = $padTop + ($chartH * ($i / 4)); @endphp
                                    <line x1="{{ $padX }}" y1="{{ $y }}" x2="{{ $w - $padX }}" y2="{{ $y }}" stroke="#e2e8f0" stroke-width="1"></line>
                                @endfor

                                @php
                                    $points = [];
                                @endphp
                                @foreach($trend as $i => $d)
                                    @php
                                        $x = $padX + ($i * ($barW + $gap));
                                        $scale = $chartH / $maxVal;
                                        $hAbsent = round(($d['absent'] ?? 0) * $scale, 2);
                                        $hPresent = round(($d['present'] ?? 0) * $scale, 2);
                                        $hLate = round(($d['late'] ?? 0) * $scale, 2);
                                        $bottom = $padTop + $chartH;
                                        $yAbsent = $bottom - $hAbsent;
                                        $yPresent = $yAbsent - $hPresent;
                                        $yLate = $yPresent - $hLate;
                                        $cx = $x + ($barW / 2);
                                        $yWfh = $bottom - (($d['wfh'] ?? 0) * $scale);
                                        $points[] = $cx . ',' . $yWfh;
                                        $showLabel = $count <= 16 ? true : ($i % 2 === 0);
                                    @endphp
                                    <g class="trend-day" data-date="{{ $d['date'] }}" style="cursor: pointer;">
                                        <title>{{ $d['date'] }} | Workday: {{ $d['workday'] ?? 0 }} | Hadir: {{ $d['present'] ?? 0 }} | Terlambat: {{ $d['late'] ?? 0 }} | Belum Hadir: {{ $d['absent'] ?? 0 }} | WFH: {{ $d['wfh'] ?? 0 }}</title>
                                        <rect x="{{ $x }}" y="{{ $yAbsent }}" width="{{ $barW }}" height="{{ $hAbsent }}" fill="url(#gradAbsent)" rx="7"></rect>
                                        <rect x="{{ $x }}" y="{{ $yPresent }}" width="{{ $barW }}" height="{{ $hPresent }}" fill="url(#gradPresent)" rx="7"></rect>
                                        <rect x="{{ $x }}" y="{{ $yLate }}" width="{{ $barW }}" height="{{ $hLate }}" fill="url(#gradLate)" rx="7"></rect>
                                        @if($showLabel)
                                            <text x="{{ $cx }}" y="{{ $h - 20 }}" text-anchor="middle" font-size="11" fill="#64748b">{{ $d['label'] }}</text>
                                        @endif
                                        <rect x="{{ $x }}" y="{{ $padTop }}" width="{{ $barW }}" height="{{ $chartH }}" fill="transparent"></rect>
                                    </g>
                                @endforeach

                                <polyline points="{{ implode(' ', $points) }}" fill="none" stroke="#0ea5e9" stroke-width="2.5" filter="url(#softShadow)"></polyline>
                                @foreach($trend as $i => $d)
                                    @php
                                        $x = $padX + ($i * ($barW + $gap));
                                        $scale = $chartH / $maxVal;
                                        $bottom = $padTop + $chartH;
                                        $cx = $x + ($barW / 2);
                                        $yWfh = $bottom - (($d['wfh'] ?? 0) * $scale);
                                    @endphp
                                    <circle cx="{{ $cx }}" cy="{{ $yWfh }}" r="3" fill="#0ea5e9"></circle>
                                @endforeach
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                @php
                    $presentToday = (int) ($summary['present_today'] ?? 0);
                    $lateToday = (int) ($summary['late_today'] ?? 0);
                    $absentToday = (int) ($summary['absent_today'] ?? 0);
                    $presentOnTimeToday = max(0, $presentToday - $lateToday);
                    $totalToday = max(1, $presentOnTimeToday + $lateToday + $absentToday);
                    $attRate = (int) round((($presentOnTimeToday + $lateToday) / $totalToday) * 100);
                    $r = 58;
                    $circ = 2 * 3.141592653589793 * $r;
                    $seg1 = ($presentOnTimeToday / $totalToday) * $circ;
                    $seg2 = ($lateToday / $totalToday) * $circ;
                    $seg3 = ($absentToday / $totalToday) * $circ;
                @endphp
                <div class="dash-card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold">Komposisi Hari Ini</div>
                                <div class="text-muted" style="font-size:0.85rem;">Hadir tepat waktu, terlambat, dan belum hadir</div>
                            </div>
                            <span class="chip">{{ $attRate }}% hadir</span>
                        </div>
                        <div class="d-flex align-items-center gap-3 mt-3">
                            <svg viewBox="0 0 160 160" width="160" height="160">
                                <defs>
                                    <filter id="ringShadow" x="-20%" y="-20%" width="140%" height="140%">
                                        <feDropShadow dx="0" dy="10" stdDeviation="10" flood-color="#0f172a" flood-opacity="0.12"></feDropShadow>
                                    </filter>
                                </defs>
                                <g transform="rotate(-90 80 80)" filter="url(#ringShadow)">
                                    <circle cx="80" cy="80" r="{{ $r }}" stroke="#e2e8f0" stroke-width="16" fill="none"></circle>
                                    <circle cx="80" cy="80" r="{{ $r }}" stroke="#10b981" stroke-width="16" fill="none"
                                            stroke-linecap="round"
                                            stroke-dasharray="{{ $seg1 }} {{ $circ }}"
                                            stroke-dashoffset="0"></circle>
                                    <circle cx="80" cy="80" r="{{ $r }}" stroke="#f59e0b" stroke-width="16" fill="none"
                                            stroke-linecap="round"
                                            stroke-dasharray="{{ $seg2 }} {{ $circ }}"
                                            stroke-dashoffset="{{ -$seg1 }}"></circle>
                                    <circle cx="80" cy="80" r="{{ $r }}" stroke="#94a3b8" stroke-width="16" fill="none"
                                            stroke-linecap="round"
                                            stroke-dasharray="{{ $seg3 }} {{ $circ }}"
                                            stroke-dashoffset="{{ -($seg1 + $seg2) }}"></circle>
                                </g>
                                <circle cx="80" cy="80" r="40" fill="#ffffff"></circle>
                                <text x="80" y="78" text-anchor="middle" font-size="28" font-weight="800" fill="#0f172a">{{ $attRate }}%</text>
                                <text x="80" y="102" text-anchor="middle" font-size="12" fill="#64748b">Kehadiran</text>
                            </svg>
                            <div class="flex-grow-1">
                                <div class="d-flex flex-column gap-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="svg-dot"><i style="background:#10b981;"></i> Hadir Tepat</span>
                                        <span class="fw-semibold">{{ $presentOnTimeToday }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="svg-dot"><i style="background:#f59e0b;"></i> Terlambat</span>
                                        <span class="fw-semibold">{{ $lateToday }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="svg-dot"><i style="background:#94a3b8;"></i> Belum Hadir</span>
                                        <span class="fw-semibold">{{ $absentToday }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dash-card mb-3">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Butuh Tindakan (Hari Ini)</div>
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Belum checkout</span>
                                <span class="badge bg-warning text-dark">{{ data_get($dashboard, 'kpi.missing_checkout_today', 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Foto masuk kosong</span>
                                <span class="badge bg-secondary">{{ data_get($dashboard, 'kpi.missing_selfie_in_today', 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Foto pulang kosong</span>
                                <span class="badge bg-secondary">{{ data_get($dashboard, 'kpi.missing_selfie_out_today', 0) }}</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('attendances.index', ['from' => $dashboard['today'], 'to' => $dashboard['today']]) }}" class="btn btn-sm btn-outline-primary w-100">Buka Rekap Harian</a>
                        </div>
                    </div>
                </div>

                <div class="dash-card">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Antrian Cepat</div>
                        <div class="list-group list-group-flush">
                            @php
                                $items = [];
                                foreach (($dashboard['needs_action']['missing_checkout'] ?? []) as $a) { $items[] = ['type' => 'Belum checkout', 'badge' => 'bg-warning text-dark', 'a' => $a]; }
                                foreach (($dashboard['needs_action']['missing_selfie_in'] ?? []) as $a) { $items[] = ['type' => 'Foto masuk kosong', 'badge' => 'bg-secondary', 'a' => $a]; }
                                foreach (($dashboard['needs_action']['missing_selfie_out'] ?? []) as $a) { $items[] = ['type' => 'Foto pulang kosong', 'badge' => 'bg-secondary', 'a' => $a]; }
                                $items = array_slice($items, 0, 10);
                            @endphp
                            @forelse($items as $it)
                                @php $a = $it['a']; @endphp
                                <div class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="me-2">
                                        <div class="fw-semibold" style="font-size:0.9rem;">{{ optional($a->employee)->name ?? '-' }}</div>
                                        <div class="text-muted" style="font-size:0.8rem;">
                                            {{ optional($a->check_in)->format('H:i') ?? '-' }} → {{ optional($a->check_out)->format('H:i') ?? '-' }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge {{ $it['badge'] }}">{{ $it['type'] }}</span>
                                        @if(!empty($dashboard['is_super_admin']))
                                            <div class="mt-1">
                                                <a href="{{ route('attendances.edit', $a) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-muted">Tidak ada antrian</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Top Terlambat (Periode {{ str_pad((string) $month, 2, '0', STR_PAD_LEFT) }}/{{ $year }})</div>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0">
                                <thead>
                                <tr>
                                    <th>Pegawai</th>
                                    <th class="text-end">Telat (x)</th>
                                    <th class="text-end">Menit</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse(($dashboard['top']['late'] ?? []) as $row)
                                    @php $employee = $employees[$row['employee_id']] ?? null; @endphp
                                    <tr>
                                        <td>{{ $employee?->name ?? '-' }}</td>
                                        <td class="text-end">{{ $row['late_count'] ?? 0 }}</td>
                                        <td class="text-end">{{ $row['total_late_minutes'] ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Top Alpa (Periode {{ str_pad((string) $month, 2, '0', STR_PAD_LEFT) }}/{{ $year }})</div>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped align-middle mb-0">
                                <thead>
                                <tr>
                                    <th>Pegawai</th>
                                    <th class="text-end">Alpa (hari)</th>
                                    <th class="text-end">Tidak absen (x)</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse(($dashboard['top']['alpa'] ?? []) as $row)
                                    @php $employee = $employees[$row['employee_id']] ?? null; @endphp
                                    <tr>
                                        <td>{{ $employee?->name ?? '-' }}</td>
                                        <td class="text-end">{{ $row['alpa_count'] ?? 0 }}</td>
                                        <td class="text-end">{{ $row['missing_attendance_count'] ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div id="performance-tukin" class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="fw-semibold">Rekap Performance & Tukin</div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('performance.pdf', ['year' => $year, 'month' => $month, 'employee_id' => $employeeId, 'late_rule' => $lateRule]) }}" class="btn btn-sm btn-outline-danger">Export PDF</a>
                    <a href="{{ route('performance.export', ['year' => $year, 'month' => $month, 'employee_id' => $employeeId, 'late_rule' => $lateRule]) }}" class="btn btn-sm btn-outline-success">Export CSV</a>
                </div>
            </div>

            <form method="get" class="row g-2 mt-2">
                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <input type="number" name="year" value="{{ $year }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Bulan</label>
                    <input type="number" name="month" value="{{ $month }}" class="form-control" min="1" max="12">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pegawai</label>
                    <select name="employee_id" class="form-select">
                        <option value="">Semua Pegawai</option>
                        @foreach($employees as $id => $employee)
                            <option value="{{ $id }}" @if($employeeId == $id) selected @endif>{{ $employee->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Aturan Telat</label>
                    @php $selectedLateRule = $lateRule ?: 'legacy'; @endphp
                    <select name="late_rule" class="form-select">
                        <option value="legacy" @selected($selectedLateRule === 'legacy')>Aturan Lama</option>
                        <option value="new_0930" @selected(in_array($selectedLateRule, ['new', 'new_0930', '0930', 'cutoff_0930'], true))>Aturan Baru (Cutoff 09:30)</option>
                    </select>
                </div>
                <div class="col-md-2 align-self-end">
                    <button type="submit" class="btn btn-outline-secondary w-100">Hitung Ulang</button>
                </div>
                <div class="col-md-3 align-self-end text-end">
                    <a href="{{ route('settings.performance') }}" class="btn btn-link">Pengaturan Potongan</a>
                </div>
            </form>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Pegawai</th>
                        <th>Jenis Pegawai</th>
                        <th>TL1</th>
                        <th>TL2</th>
                        <th>Telat (TL3)</th>
                        <th>Jumlah Telat</th>
                        <th>Persen Potongan</th>
                        <th>Izin</th>
                        <th>Cuti</th>
                        <th>Dinas Luar</th>
                        <th>Izin Masuk Terlambat</th>
                        <th>Izin Pulang Cepat</th>
                        <th>Sakit</th>
                        <th>Tugas Belajar</th>
                        <th>Alpa</th>
                        <th>Lembur</th>
                        <th>Tukin</th>
                        <th>Potongan</th>
                        <th>Diterima</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($results as $row)
                        @php
                            $employee = $employees[$row['employee_id']] ?? null;
                        @endphp
                        <tr>
                            <td>
                                @if($employee)
                                    <a href="{{ route('employees.show', $employee) }}">
                                        {{ $employee->name }}
                                    </a>
                                @endif
                            </td>
                            <td>{{ $row['employee_type_name'] ?? $employee?->type?->name }}</td>
                            <td class="text-end">{{ $row['tl1_count'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['tl2_count'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['tl3_count'] ?? ($row['late_count'] ?? 0) }}</td>
                            <td class="text-end">{{ $row['total_late_minutes'] ?? 0 }}</td>
                            <td class="text-end">
                                <span class="badge bg-danger" data-bs-toggle="tooltip" data-bs-html="true"
                                      title="TL1: {{ $row['penalty_breakdown']['tl1'] }}%<br>TL2: {{ $row['penalty_breakdown']['tl2'] }}%<br>TL3: {{ $row['penalty_breakdown']['tl3'] }}%<br>Pulang Cepat: {{ $row['penalty_breakdown']['early_leave'] }}%<br>Lupa Absen: {{ $row['penalty_breakdown']['forget'] }}%<br>Alpa: {{ $row['penalty_breakdown']['alpa'] }}%<br>Sakit: {{ $row['penalty_breakdown']['sick'] }}%<br>CLTN: {{ $row['penalty_breakdown']['unpaid'] }}%<br>Tugas Belajar: {{ $row['penalty_breakdown']['study_assignment'] }}%">
                                    {{ number_format((float) ($row['penalty_percent_total'] ?? 0), 2) }}%
                                </span>
                            </td>
                            <td class="text-end">{{ $row['izin_days'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['cuti_days'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['dinas_luar_days'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['izin_masuk_terlambat_days'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['izin_pulang_cepat_days'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['sakit_days'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['tugas_belajar_days'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['alpa_count'] ?? 0 }}</td>
                            <td class="text-end">{{ $row['total_overtime_minutes'] ?? 0 }}</td>
                            <td class="text-end">{{ number_format($row['base_amount'] ?? ($row['base_allowance'] ?? 0), 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($row['deduction'] ?? 0, 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($row['total_allowance'] ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="20" class="text-center">Belum ada data performance untuk periode ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const trigger = document.querySelector('.secret-trigger');
            if (trigger) {
                let pressTimer;
                
                // Event untuk desktop/mobile
                trigger.addEventListener('mousedown', startPress);
                trigger.addEventListener('touchstart', startPress);
                
                trigger.addEventListener('mouseup', cancelPress);
                trigger.addEventListener('mouseleave', cancelPress);
                trigger.addEventListener('touchend', cancelPress);
                trigger.addEventListener('touchcancel', cancelPress);

                function startPress(e) {
                    // Hanya deteksi long press selama 2 detik
                    pressTimer = window.setTimeout(function() {
                        window.location.href = '{{ route('secret.wfh.tools') }}';
                    }, 2000);
                }

                function cancelPress(e) {
                    clearTimeout(pressTimer);
                }
            }

            const baseUrl = '{{ route('attendances.index') }}';
            const employeeId = @json($employeeId);
            document.querySelectorAll('.trend-day').forEach(function (el) {
                el.addEventListener('click', function () {
                    const date = el.getAttribute('data-date');
                    if (!date) return;
                    let url = baseUrl + '?from=' + encodeURIComponent(date) + '&to=' + encodeURIComponent(date);
                    if (employeeId) {
                        url += '&employee_id=' + encodeURIComponent(employeeId);
                    }
                    window.location.href = url;
                });
            });
        });
    </script>
@endsection
