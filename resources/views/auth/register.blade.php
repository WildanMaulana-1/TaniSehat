
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun — TaniSehat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>

<div class="register-page">

    <main class="register-panel">
        <div class="register-content">

            <a href="{{ route('login') }}" class="brand">
                <div class="brand-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 4C11 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/>
                        <path d="M3 21c3-6 7-9 12-12"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-name">TaniSehat</div>
                    <div class="brand-tagline">Platform Pertanian Cerdas</div>
                </div>
            </a>

            <div class="eyebrow">Bergabung dengan TaniSehat</div>

            <h1>Buat Akun Baru</h1>
            <p class="intro">
                Daftar untuk memantau kesehatan tanaman, mendapatkan
                informasi pertanian, dan mencoba identifikasi awal berbasis AI.
            </p>

            @if ($errors->any())
                <div class="error-box" role="alert">
                    <strong>Pendaftaran belum berhasil.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        class="form-input"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        maxlength="255"
                        required
                        autofocus>
                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="form-input"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="username"
                        required>
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-input"
                            placeholder="Buat password"
                            autocomplete="new-password"
                            required>
                        <button type="button"
                                class="toggle-password"
                                data-target="password">
                            Lihat
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>
                    <div class="password-wrap">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            class="form-input"
                            placeholder="Ulangi password"
                            autocomplete="new-password"
                            required>
                        <button type="button"
                                class="toggle-password"
                                data-target="password_confirmation">
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    Buat Akun
                </button>
            </form>

            <p class="login-text">
                Sudah memiliki akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </p>

            <p class="security-note">
                Dengan mendaftar, data akun Anda akan disimpan untuk
                penggunaan layanan TaniSehat.
            </p>

        </div>
    </main>

    <aside class="visual-panel">
        <div class="visual-content">
            <div class="visual-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 4C11 4 5 7 5 14c0 3 2 5 5 5 7 0 10-7 10-15Z"/>
                    <path d="M3 21c3-6 7-9 12-12"/>
                </svg>
            </div>

            <h2>
                “Tanaman sehat, petani kuat, pertanian semakin maju.”
            </h2>

            <p>
                Mulai perjalanan pertanian yang lebih cerdas bersama TaniSehat.
            </p>

            <p class="visual-caption">
                Identifikasi awal &bull; Riwayat terstruktur &bull; Edukasi praktis
            </p>
        </div>
    </aside>

</div>

<script src="{{ asset('js/register.js') }}" defer></script>
</body>
</html>
