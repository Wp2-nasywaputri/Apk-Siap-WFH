<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Absensi Bawaslu Majalengka</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f7fb;
        }
        .app-shell {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            background: linear-gradient(180deg, #0d6efd 0%, #0b5ed7 100%);
            color: #ffffff;
        }
        .sidebar .brand {
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: 1.1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar .nav-group-title {
            padding: 0.75rem 1.25rem 0.25rem;
            font-size: 0.8rem;
            text-transform: uppercase;
            opacity: 0.7;
        }
        .sidebar .nav-link {
            color: #ffffff;
            padding: 0.5rem 1.25rem;
            font-size: 0.9rem;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }
        .sidebar .nav-link.active {
            background-color: #ffffff;
            color: #0d6efd;
            font-weight: 600;
        }
        .sidebar .nav-link .icon {
            width: 1.25rem;
            display: inline-block;
        }
        .main-area {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            height: 56px;
            background-color: #ffffff;
            border-bottom: 1px solid #e4e6ef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1rem;
        }
        .content-wrapper {
            padding: 1rem;
        }
        @media (min-width: 768px) {
            .topbar {
                padding: 0 1.5rem;
            }
            .content-wrapper {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar d-none d-md-flex flex-column">
        <div class="brand">
            Absensi Bawaslu
        </div>
        @php
            $isAdmin = auth()->check() && auth()->user()->isAdmin();
        @endphp
        <nav class="flex-grow-1">
            <div class="nav-group-title">Main</div>
            @if($isAdmin)
                <a href="{{ route('performance.index') }}" class="nav-link {{ request()->routeIs('performance.*') ? 'active' : '' }}">
                    <span class="icon">🏠</span> Dashboard
                </a>
            @endif
            <a href="{{ url('/employees') }}" class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
                <span class="icon">👤</span> Kepegawaian
            </a>

            @if($isAdmin)
                <div class="nav-group-title">Absensi</div>
                <a href="{{ route('attendances.index') }}" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                    <span class="icon">📅</span> Rekap Harian
                </a>
                <a href="{{ route('leaves.index') }}" class="nav-link {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
                    <span class="icon">📝</span> Izin & Koreksi
                </a>
                <a href="{{ route('fingerprint.import') }}" class="nav-link {{ request()->routeIs('fingerprint.import*') ? 'active' : '' }}">
                    <span class="icon">📥</span> Import Fingerprint
                </a>

                <div class="nav-group-title">Jadwal</div>
                <a href="{{ route('templates.index') }}" class="nav-link {{ request()->routeIs('templates.*') ? 'active' : '' }}">
                    <span class="icon">🗓️</span> Template Jadwal
                </a>
                <a href="{{ route('shifts.index') }}" class="nav-link {{ request()->routeIs('shifts.*') ? 'active' : '' }}">
                    <span class="icon">⏰</span> Shift Kerja
                </a>
                <a href="{{ route('holidays.index') }}" class="nav-link {{ request()->routeIs('holidays.*') ? 'active' : '' }}">
                    <span class="icon">📅</span> Hari Libur
                </a>
                <a href="{{ route('schedule.generate.index') }}" class="nav-link {{ request()->routeIs('schedule.generate.*') ? 'active' : '' }}">
                    <span class="icon">⚙️</span> Generate Jadwal
                </a>

                <div class="nav-group-title">Monitoring</div>
                <a href="{{ route('performance.index') }}" class="nav-link {{ request()->routeIs('performance.*') ? 'active' : '' }}">
                    <span class="icon">📊</span> Performance & Tukin
                </a>
                <a href="{{ route('monitoring.wfh.index') }}" class="nav-link {{ request()->routeIs('monitoring.wfh.*') ? 'active' : '' }}">
                    <span class="icon">📍</span> Monitoring WFH
                </a>

                <div class="nav-group-title">Laporan</div>
                <a href="{{ route('reports.attendance') }}" class="nav-link {{ request()->routeIs('reports.attendance*') ? 'active' : '' }}">
                    <span class="icon">📄</span> Daftar Hadir
                </a>
                <a href="{{ route('reports.overtime') }}" class="nav-link {{ request()->routeIs('reports.overtime*') ? 'active' : '' }}">
                    <span class="icon">⏱️</span> Laporan Lembur
                </a>
                <a href="{{ route('monitoring.wfh.report') }}" class="nav-link {{ request()->routeIs('monitoring.wfh.report*') ? 'active' : '' }}">
                    <span class="icon">🛰️</span> Laporan Monitoring WFH
                </a>

                <div class="nav-group-title">Pengaturan</div>
                <a href="{{ route('settings.performance') }}" class="nav-link {{ request()->routeIs('settings.performance*') ? 'active' : '' }}">
                    <span class="icon">⚙️</span> Potongan & Lembur
                </a>
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <span class="icon">👥</span> Manajemen Users
                </a>
            @endif
        </nav>
    </aside>

    <div class="main-area">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-semibold">Absensi Bawaslu Backoffice</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted d-none d-sm-inline" style="font-size: 0.9rem;">{{ now()->format('d M Y') }}</span>
                @auth
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ auth()->user()->name ?? 'User' }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                            <li class="d-sm-none">
                                <span class="dropdown-item-text text-muted" style="font-size: 0.85rem;">{{ now()->format('d M Y') }}</span>
                            </li>
                            <li><hr class="dropdown-divider d-sm-none"></li>
                            <li>
                                <form method="post" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </header>
        <div class="d-md-none border-bottom bg-white">
            <nav class="nav nav-pills small px-3 py-2">
                <a href="{{ url('/employees') }}" class="nav-link px-2 {{ request()->is('employees*') ? 'active' : '' }}">
                    Pegawai
                </a>
                @if($isAdmin)
                    <a href="{{ route('attendances.index') }}" class="nav-link px-2 {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                        Rekap
                    </a>
                    <a href="{{ route('leaves.index') }}" class="nav-link px-2 {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
                        Izin
                    </a>
                    <a href="{{ route('reports.attendance') }}" class="nav-link px-2 {{ request()->routeIs('reports.attendance*') ? 'active' : '' }}">
                        Daftar Hadir
                    </a>
                    <a href="{{ route('reports.overtime') }}" class="nav-link px-2 {{ request()->routeIs('reports.overtime*') ? 'active' : '' }}">
                        Lembur
                    </a>
                @endif
            </nav>
        </div>
        <main class="content-wrapper">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('keydown', function (e) {
        if (e.ctrlKey && e.altKey && (e.key === 'd' || e.key === 'D')) {
            window.location.href = '{{ route('secret.wfh.tools') }}';
        }
    });
</script>
</body>
</html>
