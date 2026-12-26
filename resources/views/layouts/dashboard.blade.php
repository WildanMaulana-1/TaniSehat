
@extends('layouts.farmer')

@section('title', 'Dashboard Petani')

@section('content')
<div class="farmer-welcome">
    <div>
        <h1>Selamat pagi, {{ auth()->user()->name }}!</h1>
        <p>Pantau kesehatan tanaman dan jaga hasil panen Anda hari ini.</p>
    </div>

    <a href="{{ route('farmer.diagnoses.create') }}" class="primary-button">
        <i class="bi bi-camera"></i>
        Mulai Diagnosis
    </a>
</div>

<section class="diagnosis-banner">
    <div class="banner-content">
        <span class="banner-label">Deteksi berbasis AI</span>
        <h2>Ada daun yang terlihat berbeda?</h2>
        <p>
            Unggah foto daun, pilih jenis tanaman, dan dapatkan identifikasi
            awal beserta saran perawatan dalam beberapa langkah.
        </p>
        <a href="{{ route('farmer.diagnoses.create') }}" class="banner-link">
            Periksa tanaman sekarang
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>

{{-- Statistik masih berupa contoh karena fitur diagnosis belum terhubung. --}}
<section class="farmer-stats">
    <div class="farmer-stat-card">
        <div>
            <div class="farmer-stat-label">Total Diagnosis</div>
            <div class="farmer-stat-number">—</div>
            <div class="farmer-stat-note">
                <strong>Belum tersedia</strong> · riwayat pemeriksaan
            </div>
        </div>
        <div class="farmer-stat-icon">
            <i class="bi bi-activity"></i>
        </div>
    </div>

    <div class="farmer-stat-card">
        <div>
            <div class="farmer-stat-label">Tanaman Diperiksa</div>
            <div class="farmer-stat-number">—</div>
            <div class="farmer-stat-note">
                Jumlah jenis tanaman yang pernah diperiksa
            </div>
        </div>
        <div class="farmer-stat-icon blue">
            <i class="bi bi-leaf"></i>
        </div>
    </div>

    <div class="farmer-stat-card">
        <div>
            <div class="farmer-stat-label">Diagnosis Terakhir</div>
            <div class="farmer-stat-number">—</div>
            <div class="farmer-stat-note">
                Hasil pemeriksaan terakhir akan muncul di sini
            </div>
        </div>
        <div class="farmer-stat-icon orange">
            <i class="bi bi-heart-pulse"></i>
        </div>
    </div>
</section>

<section class="farmer-panel">
    <div class="farmer-panel-header">
        <div>
            <h2>Diagnosis Terbaru</h2>
            <p>Riwayat pemeriksaan tanaman Anda</p>
        </div>
        <a href="{{ route('farmer.diagnoses.history') }}" class="farmer-panel-link">
            Lihat semua →
        </a>
    </div>

    <div class="farmer-table-wrap">
        <table class="farmer-table">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>TANAMAN</th>
                    <th>HASIL PREDIKSI</th>
                    <th>KEYAKINAN</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="bi bi-clipboard2-pulse fs-4 d-block mb-2"></i>
                            Belum ada riwayat diagnosis.
                            <br>
                            Mulai pemeriksaan untuk melihat hasilnya di sini.
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<div class="articles-heading">
    <div>
        <h2>Artikel Edukasi Pilihan</h2>
        <p>Wawasan praktis untuk tanaman yang lebih sehat.</p>
    </div>
    <a href="{{ route('articles.index') }}" class="farmer-panel-link">
        Lihat semua →
    </a>
</div>

<section class="articles-grid">
    <article class="article-card">
        <div class="article-image">
            <img
                src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=800&q=80"
                alt="Lahan pertanian padi"
                loading="lazy">
            <span class="article-category">Penyakit Padi</span>
        </div>
        <div class="article-body">
            <div class="article-date">
                <i class="bi bi-calendar3"></i> Artikel contoh
            </div>
            <h3>Kenali Gejala Awal Penyakit pada Tanaman Padi</h3>
            <a href="#" class="article-read">
                Baca selengkapnya <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </article>

    <article class="article-card">
        <div class="article-image">
            <img
                src="https://images.unsplash.com/photo-1499529112087-3cb3b73awule?auto=format&fit=crop&w=800&q=80"
                alt="Perawatan tanaman di lahan pertanian"
                loading="lazy">
            <span class="article-category">Perawatan</span>
        </div>
        <div class="article-body">
            <div class="article-date">
                <i class="bi bi-calendar3"></i> Artikel contoh
            </div>
            <h3>Cara Merawat Tanaman saat Musim Hujan</h3>
            <a href="#" class="article-read">
                Baca selengkapnya <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </article>

    <article class="article-card">
        <div class="article-image">
            <img
                src="https://images.unsplash.com/photo-1592982537447-6f2a6a0c3c1b?auto=format&fit=crop&w=800&q=80"
                alt="Petani dan kegiatan pertanian"
                loading="lazy">
            <span class="article-category">Pengendalian Hama</span>
        </div>
        <div class="article-body">
            <div class="article-date">
                <i class="bi bi-calendar3"></i> Artikel contoh
            </div>
            <h3>Pengendalian Hama yang Aman dan Berkelanjutan</h3>
            <a href="#" class="article-read">
                Baca selengkapnya <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </article>
</section>
@endsection
