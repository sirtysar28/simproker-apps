<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php
    $user = auth()->user();
    $isAdmin = $user && $user->isAdminLevel();
    $isSuperAdmin = $user && $user->hasRole('super_admin');
    $isViewer = $user && $user->hasRole('viewer');

    // Cek apakah tabel works ada
    $hasWorksTable = \Illuminate\Support\Facades\Schema::hasTable('works');
    $waitingCount = 0;
    $overdueCount = 0;
    
    if ($isAdmin && $hasWorksTable) {
        try {
            $waitingCount = \App\Models\Work::where('status', 'menunggu_verifikasi')->count();
            // Cek apakah kolom target_date ada
            if (\Illuminate\Support\Facades\Schema::hasColumn('works', 'target_date')) {
                $overdueCount = \App\Models\Work::whereDate('target_date', '<', now()->toDateString())
                    ->whereNotIn('status', ['selesai', 'dibatalkan'])
                    ->count();
            }
        } catch (\Exception $e) {
            $waitingCount = 0;
            $overdueCount = 0;
        }
    }
@endphp

<div class="app-wrapper">
    <!-- Sidebar -->
    <aside class="app-sidebar" id="appSidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-clipboard-data-check"></i></div>
            <div>
                <div class="brand-title">SIMPROKER</div>
                <div class="brand-sub">MONITORING PROGRES KERJA</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            @if ($isAdmin || $isViewer)
                <a href="{{ route('works.index') }}" class="nav-link {{ request()->routeIs('works.index', 'works.show', 'works.edit') ? 'active' : '' }}">
                    <i class="bi bi-briefcase"></i> Semua Pekerjaan
                </a>
            @endif

            @if ($user && ($user->isPic() || $isAdmin))
                <a href="{{ route('works.my') }}" class="nav-link {{ request()->routeIs('works.my') ? 'active' : '' }}">
                    <i class="bi bi-person-check"></i> Pekerjaan Saya
                </a>
            @endif

            @if ($isAdmin)
                <div class="nav-section">Operasional</div>
                <a href="{{ route('works.create') }}" class="nav-link {{ request()->routeIs('works.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle"></i> Buat Pekerjaan
                </a>
                <a href="{{ route('works.verification-queue') }}" class="nav-link {{ request()->routeIs('works.verification-queue') ? 'active' : '' }}">
                    <i class="bi bi-check2-square"></i> Menunggu Verifikasi
                    @if ($waitingCount > 0)
                        <span class="badge bg-danger nav-badge">{{ $waitingCount }}</span>
                    @endif
                </a>
            @endif

            <div class="nav-section">Monitoring</div>
            <a href="{{ route('monitoring.map') }}" class="nav-link {{ request()->routeIs('monitoring.map') ? 'active' : '' }}">
                <i class="bi bi-map"></i> Peta Monitoring
            </a>
            <a href="{{ route('monitoring.overdue') }}" class="nav-link {{ request()->routeIs('monitoring.overdue') ? 'active' : '' }}">
                <i class="bi bi-alarm"></i> Overdue
                @if ($overdueCount > 0)
                    <span class="badge bg-danger nav-badge">{{ $overdueCount }}</span>
                @endif
            </a>
            @if ($isAdmin || $isViewer)
                <a href="{{ route('monitoring.performance') }}" class="nav-link {{ request()->routeIs('monitoring.performance') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i> Performa PIC
                </a>
            @endif

            @if ($isAdmin || $isViewer)
                <div class="nav-section">Laporan</div>
                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan & Export
                </a>
            @endif

            @if ($isAdmin)
                <div class="nav-section">Master Data</div>
                @if ($isSuperAdmin)
                    <a href="{{ route('master.users.index') }}" class="nav-link {{ request()->routeIs('master.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> User & Role
                    </a>
                @endif
                <a href="{{ route('master.departments.index') }}" class="nav-link {{ request()->routeIs('master.departments.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3"></i> Divisi
                </a>
                <a href="{{ route('master.regions.index') }}" class="nav-link {{ request()->routeIs('master.regions.*') ? 'active' : '' }}">
                    <i class="bi bi-geo"></i> Wilayah
                </a>
                <a href="{{ route('master.work-types.index') }}" class="nav-link {{ request()->routeIs('master.work-types.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Jenis Pekerjaan
                </a>

                <div class="nav-section">Integrasi</div>
                <a href="{{ route('google-form.index') }}" class="nav-link {{ request()->routeIs('google-form.*') ? 'active' : '' }}">
                    <i class="bi bi-google"></i> Google Form
                </a>
                <a href="{{ route('activity-logs.index') }}" class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i> Activity Log
                </a>
            @endif
        </nav>
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Main -->
    <div class="app-main">
        <header class="app-topbar d-flex align-items-center gap-2">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggle" type="button">
                <i class="bi bi-list"></i>
            </button>

            <div class="d-none d-md-block text-muted small">
                <i class="bi bi-calendar3"></i> {{ now()->translatedFormat('l, d F Y') }}
            </div>

            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- NOTIFIKASI -->
                <div class="dropdown">
                    <button class="btn btn-light position-relative" data-bs-toggle="dropdown" type="button">
                        <i class="bi bi-bell"></i>
                        @if ($user->unreadNotifications->count() > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem">
                                {{ min($user->unreadNotifications->count(), 99) }}
                            </span>
                        @endif
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" style="width:320px;max-height:400px;overflow-y:auto">
                        <li class="dropdown-header d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-bell me-1"></i> Notifikasi</span>
                            <a href="{{ route('notifications.mark-all-read') }}" class="small text-decoration-none">Tandai semua dibaca</a>
                        </li>
                        @forelse ($user->unreadNotifications->take(8) as $notif)
                            <li>
                                <a class="dropdown-item py-2 small" href="{{ route('notifications.read', $notif->id) }}">
                                    <div class="fw-600">{{ $notif->data['title'] ?? 'Notifikasi' }}</div>
                                    <div class="text-muted text-truncate" style="max-width:260px">{{ $notif->data['message'] ?? '' }}</div>
                                    <div class="text-xs text-muted mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                                </a>
                            </li>
                        @empty
                            <li><span class="dropdown-item text-muted small">Tidak ada notifikasi baru.</span></li>
                        @endforelse
                        @if ($user->notifications()->count() > 0)
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center small" href="{{ route('notifications.index') }}">Lihat semua notifikasi</a></li>
                        @endif
                    </ul>
                </div>

                <!-- User -->
                <div class="dropdown">
                    <button class="btn btn-light d-flex align-items-center gap-2" data-bs-toggle="dropdown" type="button">
                        <span class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:30px;height:30px;font-size:.8rem;font-weight:700">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                        <span class="d-none d-sm-block">
                            <span class="d-block fw-600" style="font-size:.82rem;line-height:1">{{ $user->name }}</span>
                            <span class="text-muted" style="font-size:.7rem">{{ $user->role_label ?? 'User' }}</span>
                        </span>
                        <i class="bi bi-chevron-down small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item py-2 text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="app-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show py-2">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show py-2">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <strong>Periksa kembali input Anda:</strong>
                    <ul class="mb-0 mt-1 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="text-center text-muted small py-3 border-top bg-white">
            &copy; {{ date('Y') }} SIMPROKER &mdash; Sistem Monitoring Progres Kerja
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>