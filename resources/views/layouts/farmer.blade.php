<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Petani') — TaniSehat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/farmer-dashboard.css') }}">

    @stack('styles')
</head>
<body>

<div class="farmer-shell">

    <aside class="farmer-sidebar" id="farmerSidebar">
        <a href="{{ route('dashboard') }}" class="farmer-brand">
            <span class="farmer-brand-icon">
              <i class="bi bi-flower1"></i>
            </span>
            <span>
                <strong>TaniSehat</strong>
                <small>TUMBUH LEBIH CERDAS</small>
            </span>
        </a>

        <div class="farmer-nav-label">MENU UTAMA</div>

        <nav class="farmer-nav">
            <a href="{{ route('dashboard') }}"
               class="farmer-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('farmer.diagnoses.create') }}" 
                class="farmer-nav-link {{ request()->routeIs('farmer.diagnoses.create') ? 'active' : '' }}">
                <i class="bi bi-bug"></i>
                <span>Deteksi Penyakit</span>
            </a>

            <a href="{{ route('farmer.diagnoses.history') }}" class="farmer-nav-link {{ request()->routeIs('farmer.diagnoses.history') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Diagnosis</span>
            </a>
            
            <a href="{{ route('articles.index') }}"
            class="farmer-nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span>Artikel Edukasi</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="farmer-nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                <span>Profil Saya</span>
            </a>
        </nav>

        <div class="farmer-sidebar-bottom">
            <div class="farmer-tip">
                <strong><i class="bi bi-lightbulb"></i> Tips foto daun</strong>
                <p>
                    Gunakan cahaya alami dan pastikan seluruh permukaan
                    daun terlihat jelas.
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="farmer-logout">
                    <i class="bi bi-box-arrow-left"></i>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="farmer-main">

        <header class="farmer-topbar">
            <button type="button" class="farmer-menu-button"
                    id="farmerMenuButton" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>

            <div class="farmer-topbar-title">
                <strong>Ruang Kerja Petani</strong>
                <small>Selamat datang di TaniSehat</small>
            </div>

            <div class="farmer-topbar-actions">
                @if (auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="admin-preview">
                        Lihat sebagai Admin
                    </a>
                @endif

                <button class="farmer-notification" type="button"
                        aria-label="Notifikasi">
                    <i class="bi bi-bell"></i>
                </button>

                <div class="farmer-user">
                    <div class="farmer-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 2)) }}
                    </div>
                    <div class="farmer-user-info">
                        <strong>{{ auth()->user()->name ?? 'Petani' }}</strong>
                        <small>Petani</small>
                    </div>
                </div>
            </div>
        </header>

        <main class="farmer-content">
            @yield('content')
        </main>

    </div>
</div>

<script>
    const farmerMenuButton = document.getElementById('farmerMenuButton');
    const farmerSidebar = document.getElementById('farmerSidebar');

    farmerMenuButton?.addEventListener('click', function () {
        farmerSidebar?.classList.toggle('open');
    });
</script>

@stack('scripts')

</body>
</html>
