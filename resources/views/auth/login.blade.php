
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — TaniSehat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
<div class="login-page">

    <main class="login-panel">
        <div class="login-content">

            <div class="brand">
                <div class="brand-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M20 4C11 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/>
                        <path d="M3 21c3-6 7-9 12-12"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-name">TaniSehat</div>
                    <div class="brand-tagline">Platform Pertanian Cerdas</div>
                </div>
            </div>

            <div class="eyebrow">Platform Pertanian Cerdas</div>

            <h1>Selamat Datang Kembali</h1>
            <p class="intro">
                Masuk untuk memantau kesehatan tanaman dan mendapatkan
                identifikasi awal berbasis AI.
            </p>

            @if ($errors->any())
                <div class="error-box" role="alert">
                    <strong>Login gagal.</strong>
                    <ul style="margin: 6px 0 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('status'))
                <div class="status-box">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input
                        id="email"
                        class="form-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="username"
                        required
                        autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="password-wrap">
                        <input
                            id="password"
                            class="form-input"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            required>

                        <button type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Tampilkan password">
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember">
                        <input type="checkbox" name="remember" value="1">
                        Ingat saya
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="submit-btn">Masuk</button>
            </form>

            <div class="demo-box">
                <button type="button" class="demo-btn"
                        data-email="selamet@gmail.com">
                    Demo Petani
                </button>
                <button type="button" class="demo-btn"
                        data-email="wildannn0710@gmail.com">
                    Demo Admin
                </button>
            </div>

            <div class="register-text">
                Belum memiliki akun?
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Buat Akun</a>
                @else
                    <span>Hubungi administrator</span>
                @endif
            </div>

        </div>
    </main>

    <aside class="visual-panel">
        <div class="visual-content">
            <div class="visual-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="M20 4C11 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/>
                    <path d="M3 21c3-6 7-9 12-12"/>
                </svg>
            </div>

            <h2>
                “Membantu petani mengambil keputusan lebih cepat melalui teknologi yang mudah digunakan.”
            </h2>

            <p>Identifikasi awal &bull; Riwayat terstruktur &bull; Edukasi praktis</p>
            <p class="visual-caption">
                TaniSehat — Teknologi cerdas untuk pertanian yang lebih sehat.
            </p>
        </div>
    </aside>

</div>

<script src="{{ asset('js/login.js') }}" defer></script>
</body>
</html>
