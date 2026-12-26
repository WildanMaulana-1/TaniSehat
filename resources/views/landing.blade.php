
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TaniSehat - Pertanian Cerdas untuk Masa Depan</title>

    <meta name="description"
          content="TaniSehat membantu petani mendeteksi penyakit tanaman menggunakan teknologi AI dan mendapatkan rekomendasi penanganan.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-light fixed-top landing-navbar">
    <div class="container">

        <a class="navbar-brand brand-logo" href="{{ route('home') }}">
            <span class="brand-icon">
                <i class="bi bi-flower1"></i>
            </span>

            <span>
                <strong>TaniSehat</strong>
                <small>Pertanian Cerdas</small>
            </span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#fitur">Fitur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#cara-kerja">Cara Kerja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#artikel">Edukasi</a>
                </li>
            </ul>

            <div class="navbar-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-login">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-login">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary-green">
                        Daftar Sekarang
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>


{{-- HERO --}}
<section class="hero-section" id="beranda">
    <div class="container">
        <div class="row align-items-center gy-5">

            <div class="col-lg-6">
                <div class="hero-content">

                    <div class="hero-label">
                        <i class="bi bi-stars"></i>
                        Teknologi AI untuk Pertanian Indonesia
                    </div>

                    <h1>
                        Pertanian Lebih
                        <span>Cerdas, Sehat,</span>
                        dan Produktif.
                    </h1>

                    <p>
                        Kenali penyakit tanaman lebih awal dengan teknologi
                        kecerdasan buatan. Dapatkan informasi dan rekomendasi
                        penanganan untuk membantu menjaga kesehatan tanaman Anda.
                    </p>

                    <div class="hero-buttons">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-primary-green btn-lg">
                                Buka Dashboard
                                <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary-green btn-lg">
                                Mulai Sekarang
                                <i class="bi bi-arrow-right ms-2"></i>
                            </a>

                            <a href="#tentang" class="btn btn-outline-green btn-lg">
                                Pelajari Lebih Lanjut
                            </a>
                        @endauth
                    </div>

                    <div class="hero-trust">
                        <div class="trust-item">
                            <i class="bi bi-check-circle-fill"></i>
                            Deteksi berbasis AI
                        </div>
                        <div class="trust-item">
                            <i class="bi bi-check-circle-fill"></i>
                            Informasi praktis
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-visual">

                    <div class="hero-image">
                        <div class="hero-image-content">
                            <div class="hero-leaf">
                                <i class="bi bi-flower2"></i>
                            </div>
                            <h3>Jaga Tanaman, Jaga Masa Depan</h3>
                            <p>Mulai pertanian yang lebih cerdas bersama TaniSehat.</p>
                        </div>
                    </div>

                    <div class="floating-card floating-top">
                        <div class="floating-icon">
                            <i class="bi bi-cpu"></i>
                        </div>
                        <div>
                            <strong>AI Plant Diagnosis</strong>
                            <small>Analisis kesehatan tanaman</small>
                        </div>
                    </div>

                    <div class="floating-card floating-bottom">
                        <div class="floating-icon success-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <strong>Rekomendasi Perawatan</strong>
                            <small>Informasi penanganan tanaman</small>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


{{-- FITUR --}}
<section class="features-section section-padding" id="fitur">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-label">FITUR UNGGULAN</span>
            <h2>Solusi Cerdas untuk Kebutuhan Petani</h2>
            <p>
                Teknologi dan informasi yang membantu petani merawat tanaman
                dengan lebih terarah.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon green-bg">
                        <i class="bi bi-camera"></i>
                    </div>
                    <h5>Deteksi Penyakit AI</h5>
                    <p>
                        Analisis gambar tanaman untuk membantu mengenali
                        indikasi penyakit.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon blue-bg">
                        <i class="bi bi-clipboard2-pulse"></i>
                    </div>
                    <h5>Hasil Diagnosis</h5>
                    <p>
                        Lihat hasil prediksi dan informasi penyakit
                        berdasarkan proses diagnosis.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon orange-bg">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <h5>Rekomendasi Perawatan</h5>
                    <p>
                        Dapatkan informasi penanganan dan pencegahan
                        penyakit tanaman.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon purple-bg">
                        <i class="bi bi-journal-richtext"></i>
                    </div>
                    <h5>Artikel Edukasi</h5>
                    <p>
                        Pelajari informasi pertanian melalui artikel
                        edukasi untuk petani.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- TENTANG --}}
<section class="about-section section-padding" id="tentang">
    <div class="container">
        <div class="row align-items-center gy-5">

            <div class="col-lg-6">
                <div class="about-visual">
                    <div class="about-icon">
                        <i class="bi bi-tree-fill"></i>
                    </div>
                    <div class="about-decoration decoration-one"></div>
                    <div class="about-decoration decoration-two"></div>
                    <span class="about-caption">
                        Teknologi untuk pertanian berkelanjutan
                    </span>
                </div>
            </div>

            <div class="col-lg-6">
                <span class="section-label">TENTANG TANISEHAT</span>

                <h2 class="about-title">
                    Mendukung Petani Melalui Teknologi Digital
                </h2>

                <p class="about-description">
                    TaniSehat merupakan platform pertanian cerdas yang
                    dirancang untuk membantu petani memperoleh informasi
                    mengenai kesehatan tanaman melalui teknologi kecerdasan
                    buatan.
                </p>

                <p class="about-description">
                    Melalui fitur diagnosis, riwayat pemeriksaan, rekomendasi
                    penanganan, dan artikel edukasi, TaniSehat mendukung
                    pengambilan keputusan pertanian yang lebih informatif.
                </p>

                <div class="about-points">
                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        Membantu mengenali penyakit tanaman
                    </div>
                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        Menyediakan informasi penanganan
                    </div>
                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        Mendukung literasi pertanian digital
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- CARA KERJA --}}
<section class="workflow-section section-padding" id="cara-kerja">
    <div class="container">

        <div class="section-heading text-center">
            <span class="section-label">CARA KERJA</span>
            <h2>Mulai Diagnosis dalam Beberapa Langkah</h2>
            <p>
                Ikuti proses sederhana untuk menggunakan fitur diagnosis
                tanaman TaniSehat.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="workflow-card">
                    <div class="workflow-number">01</div>
                    <div class="workflow-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h5>Buat Akun</h5>
                    <p>
                        Daftar dan masuk ke akun TaniSehat sebagai petani.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="workflow-card">
                    <div class="workflow-number">02</div>
                    <div class="workflow-icon">
                        <i class="bi bi-camera"></i>
                    </div>
                    <h5>Unggah Foto Tanaman</h5>
                    <p>
                        Pilih jenis tanaman dan unggah foto untuk
                        menjalankan proses diagnosis.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="workflow-card">
                    <div class="workflow-number">03</div>
                    <div class="workflow-icon">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <h5>Lihat Hasil Diagnosis</h5>
                    <p>
                        Pelajari hasil prediksi dan rekomendasi
                        penanganan yang tersedia.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ARTIKEL EDUKASI --}}
<section class="articles-section section-padding" id="artikel">
    <div class="container">

        <div class="section-heading">
            <span class="section-label">PUSAT INFORMASI</span>
            <h2>Artikel Edukasi Pertanian</h2>
            <p>
                Perluas pengetahuan mengenai tanaman dan perawatan pertanian.
            </p>
        </div>

        <div class="row g-4">

            @forelse (
                \App\Models\Article::where('status', 'published')
                    ->latest()
                    ->take(3)
                    ->get() as $article
            )
                <div class="col-md-6 col-lg-4">
                    <article class="article-card">

                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}"
                                 class="article-image"
                                 alt="{{ $article->title }}">
                        @else
                            <div class="article-placeholder">
                                <i class="bi bi-journal-richtext"></i>
                            </div>
                        @endif

                        <div class="article-content">
                            <span class="article-category">
                                {{ $article->category ?? 'Edukasi Pertanian' }}
                            </span>

                            <h5>{{ $article->title }}</h5>

                            <p>
                                {{ \Illuminate\Support\Str::limit($article->excerpt, 110) }}
                            </p>

                            <a href="{{ route('articles.show', $article) }}">
                                Baca Selengkapnya
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-articles">
                        <i class="bi bi-journal-text"></i>
                        <p>Artikel edukasi akan segera tersedia.</p>
                    </div>
                </div>
            @endforelse

        </div>

    </div>
</section>


{{-- CTA --}}
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <span>PERTANIAN CERDAS DIMULAI DARI SINI</span>

            <h2>
                Mari Wujudkan Pertanian yang Lebih Sehat dan Produktif.
            </h2>

            <p>
                Manfaatkan teknologi untuk membantu menjaga kesehatan tanaman
                dan meningkatkan pengetahuan pertanian Anda.
            </p>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-cta">
                    Masuk ke Dashboard
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-cta">
                    Daftar Gratis Sekarang
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            @endauth
        </div>
    </div>
</section>


{{-- FOOTER --}}
<footer class="footer-section">
    <div class="container">

        <div class="row gy-4">

            <div class="col-lg-5">
                <a href="{{ route('home') }}" class="footer-brand">
                    <i class="bi bi-flower1"></i>
                    TaniSehat
                </a>

                <p class="footer-description">
                    Platform pertanian cerdas untuk membantu petani
                    mengenali penyakit tanaman dan memperoleh informasi
                    perawatan melalui teknologi digital.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h6>Navigasi</h6>
                <a href="#beranda">Beranda</a>
                <a href="#fitur">Fitur</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="#cara-kerja">Cara Kerja</a>
            </div>

            <div class="col-6 col-lg-4">
                <h6>Akun</h6>
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar Petani</a>
                <a href="{{ route('articles.index') }}">Artikel Edukasi</a>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                &copy; {{ date('Y') }} TaniSehat.
                Semua hak cipta dilindungi.
            </p>
            <span>Pertanian Cerdas untuk Masa Depan.</span>
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>