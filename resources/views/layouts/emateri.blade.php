<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} | E-Materi - Sistem Pengelolaan Materi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-main: #eef2ff;
            --sidebar-bg: rgba(248, 250, 255, 0.92);
            --active-grad: linear-gradient(135deg, #4b74f6 0%, #9b51e0 100%);
        }
        body {
            background-color: var(--bg-main);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1e293b;
            overflow-x: hidden;
            position: relative;
        }
        /* Background gradasi cahaya lembut + pola titik halus */
        .bg-canvas-wow {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background:
                radial-gradient(circle at 12% 14%, rgba(75, 116, 246, 0.20), transparent 36%),
                radial-gradient(circle at 88% 18%, rgba(155, 81, 224, 0.18), transparent 38%),
                radial-gradient(circle at 75% 86%, rgba(20, 184, 166, 0.16), transparent 40%),
                linear-gradient(180deg, #f5f7ff 0%, #e8eeff 100%);
        }
        .bg-canvas-wow::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(75, 116, 246, 0.12) 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.65;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            backdrop-filter: blur(10px);
            border-right: 1px solid rgba(203, 213, 225, 0.65);
        }
        .brand-badge {
            background: linear-gradient(135deg, #3b66f5, #6366f1);
            color: #fff;
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(59, 102, 245, 0.25);
        }
        .nav-pill-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 16px;
            border-radius: 14px;
            color: #334155;
            font-weight: 500;
            text-decoration: none;
            margin-bottom: 6px;
            transition: all 0.2s ease;
        }
        .nav-pill-custom:hover {
            background: #eaeefc;
            color: #3b66f5;
        }
        .nav-pill-custom.active {
            background: var(--active-grad);
            color: #ffffff !important;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.28);
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 8px 26px rgba(30, 41, 59, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-glass:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(75, 116, 246, 0.11);
        }
        /* 4 Kartu Statistik Atas sesuai gambar */
        .stat-card-blue {
            background: linear-gradient(135deg, #dce9ff 0%, #eef4ff 100%);
            border: 1px solid #cfe0ff;
        }
        .stat-card-teal {
            background: linear-gradient(135deg, #d2f6ee 0%, #ebfbf7 100%);
            border: 1px solid #bceee3;
        }
        .stat-card-amber {
            background: linear-gradient(135deg, #ffefd0 0%, #fff8eb 100%);
            border: 1px solid #fde2b0;
        }
        .stat-card-purple {
            background: linear-gradient(135deg, #e8e3ff 0%, #f5f3ff 100%);
            border: 1px solid #d9d1ff;
        }
        .stat-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.15rem;
        }
        .pill-top {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 8px 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
    </style>
</head>
<body>
<div class="bg-canvas-wow"></div>

@php
    $navLinks = [
        ['route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'bi-grid-fill', 'iconColor' => '#3b66f5', 'label' => 'Dashboard', 'sparkle' => true],
        ['route' => 'mapel.index', 'pattern' => 'mapel.*', 'icon' => 'bi-book-half', 'iconColor' => '#6366f1', 'label' => 'Mata Pelajaran'],
        ['route' => 'materi.index', 'pattern' => 'materi.*', 'icon' => 'bi-folder-fill', 'iconColor' => '#f59e0b', 'label' => 'Kelola Materi'],
        ['route' => 'fitur.tugas', 'pattern' => 'fitur.tugas', 'icon' => 'bi-check-square-fill', 'iconColor' => '#14b8a6', 'label' => 'Tugas & Kuis', 'badge' => 'Baru'],
        ['route' => 'fitur.sertifikat', 'pattern' => 'fitur.sertifikat', 'icon' => 'bi-award-fill', 'iconColor' => '#eab308', 'label' => 'Sertifikat & Prestasi'],
        ['route' => 'fitur.jadwal', 'pattern' => 'fitur.jadwal', 'icon' => 'bi-calendar-event-fill', 'iconColor' => '#ef4444', 'label' => 'Jadwal Belajar'],
    ];
@endphp

<div class="d-flex">
    {{-- Sidebar Desktop --}}
    <aside class="sidebar d-none d-lg-flex flex-column justify-content-between p-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-4">
                <span class="brand-badge"><i class="bi bi-book-fill"></i></span>
                <span class="fw-bold fs-4 text-dark tracking-tight">E-Materi.</span>
            </div>

            <div class="text-muted small fw-semibold mb-3" style="font-size: 0.8rem;">
                Student-Friendly Navigation
            </div>

            @foreach ($navLinks as $item)
                @php $isActive = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}" class="nav-pill-custom {{ $isActive ? 'active' : '' }}">
                    <span class="d-flex align-items-center gap-3">
                        <i class="bi {{ $item['icon'] }}" style="color: {{ $isActive ? '#fff' : $item['iconColor'] }}; font-size: 1.1rem;"></i>
                        <span>{{ $item['label'] }}</span>
                    </span>
                    @if (!empty($item['sparkle']) && $isActive)
                        <i class="bi bi-stars text-warning"></i>
                    @endif
                    @if (!empty($item['badge']))
                        <span class="badge rounded-pill px-2 py-1" style="background: #6366f1; font-size: 0.68rem;">
                            {{ $item['badge'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        <form method="POST" action="{{ route('logout') }}" class="pt-4">
            @csrf
            <button type="submit" class="btn btn-link text-danger text-decoration-none fw-semibold d-flex align-items-center gap-2 px-3">
                <i class="bi bi-box-arrow-left fs-5"></i> Keluar
            </button>
        </form>
    </aside>

    {{-- Main Content --}}
    <div class="flex-grow-1 min-vh-100 d-flex flex-column">
        {{-- Mobile Topbar --}}
        <header class="d-lg-none bg-white border-bottom px-3 py-2 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light border" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="fw-bold text-primary">E-Materi.</span>
            </div>
            <span class="badge bg-warning-subtle text-dark rounded-pill">🔥 5 Hari Beruntun</span>
        </header>

        {{-- Offcanvas Menu untuk HP --}}
        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav">
            <div class="offcanvas-header border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <span class="brand-badge"><i class="bi bi-book-fill"></i></span>
                    <h5 class="offcanvas-title fw-bold mb-0">E-Materi.</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-2">Student-Friendly Navigation</div>
                    @foreach ($navLinks as $item)
                        @php $isActive = request()->routeIs($item['pattern']); @endphp
                        <a href="{{ route($item['route']) }}" class="nav-pill-custom {{ $isActive ? 'active' : '' }}">
                            <span class="d-flex align-items-center gap-3">
                                <i class="bi {{ $item['icon'] }}" style="color: {{ $isActive ? '#fff' : $item['iconColor'] }};"></i>
                                <span>{{ $item['label'] }}</span>
                            </span>
                            @if (!empty($item['badge']))
                                <span class="badge rounded-pill bg-primary">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-3">Keluar</button>
                </form>
            </div>
        </div>

        {{-- Area Konten --}}
        <main class="p-3 p-lg-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 border-0 shadow-sm">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>