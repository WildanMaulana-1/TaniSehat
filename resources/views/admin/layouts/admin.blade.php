<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — TaniSehat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-articles.css') }}">
@stack('styles')
</head>
<body>

<div class="admin-shell">

    <aside class="admin-sidebar" id="adminSidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="brand-icon">
                <i class="bi bi-leaf"></i>
            </span>
            <span>
                <strong>TaniSehat</strong>
                <small>PANEL ADMINISTRATOR</small>
            </span>
        </a>

        <div class="sidebar-label">ADMINISTRASI</div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard Admin</span>
            </a>

            <a href="{{ route('admin.articles.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span>Manajemen Artikel</span>
            </a>

            <a href="{{ route('admin.reports.diagnoses') }}"
                class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i>
                <span>Laporan Diagnosis</span>
            </a>

            <a href="{{ route('admin.plants.index') }}"
                class="{{ request()->routeIs('admin.plants.*') ? 'active' : '' }}">
                    <i class="bi bi-flower1"></i>
                    <span>Manajemen Tanaman</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Manajemen Pengguna</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-link">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main">

        <header class="admin-topbar">
            <button class="mobile-menu" id="mobileMenu"
                    type="button" aria-label="Buka navigasi">
                <i class="bi bi-list"></i>
            </button>

            <div class="topbar-title">
                <strong>@yield('header_title', 'Ruang Kerja Admin')</strong>
                <small>Platform pertanian cerdas TaniSehat</small>
            </div>

            <div class="topbar-actions">
                <a href="{{ route('dashboard') }}" class="farmer-preview">
                    Lihat sebagai Petani
                </a>

                <button type="button" class="icon-button"
                        aria-label="Notifikasi">
                    <i class="bi bi-bell"></i>
                </button>

                <div class="admin-profile">
                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                    </div>
                    <div class="profile-text">
                        <strong>{{ auth()->user()->name ?? 'Administrator' }}</strong>
                        <small>Administrator</small>
                    </div>
                </div>
            </div>
        </header>

        <main class="admin-content">
            @yield('content')
        </main>

    </div>
</div>

<script>
    const menuButton = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('adminSidebar');

    if (menuButton && sidebar) {
        menuButton.addEventListener('click', function () {
            sidebar.classList.toggle('sidebar-open');
        });
    }
</script>

</body>
</html>
