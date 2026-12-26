@extends('layouts.farmer')

@section('title', 'Dashboard Petani')

@section('content')
<div class="farmer-welcome">
    <div>
        <h1>Selamat pagi, {{ auth()->user()->name }}!</h1>
        <p>Pantau kesehatan tanaman dan jaga hasil panen Anda hari ini.</p>
    </div>
    <a href="{{ route('farmer.diagnoses.create') }}" class="primary-button">
        <i class="bi bi-camera"></i> Mulai Diagnosis
    </a>
</div>

<section class="diagnosis-banner">
    <div class="banner-content">
        <span class="banner-label">Deteksi berbasis AI</span>
        <h2>Ada daun yang terlihat berbeda?</h2>
        <p>Unggah foto daun, pilih jenis tanaman, dan dapatkan identifikasi awal beserta saran perawatan dalam beberapa langkah.</p>
        <a href="{{ route('farmer.diagnoses.create') }}" class="banner-link">
            Periksa tanaman sekarang <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>


<section class="farmer-panel">
    <div class="farmer-panel-header">
        <div>
            <h2>Diagnosis Terbaru</h2>
            <p>Riwayat pemeriksaan tanaman Anda</p>
        </div>

        <a href="{{ route('farmer.diagnoses.history') }}"
           class="farmer-panel-link">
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
                </tr>
            </thead>

            <tbody>
                @forelse ($recentDiagnoses as $diagnosis)
                    <tr>
                        <td>
                            {{ $diagnosis->created_at->format('d M Y, H:i') }}
                        </td>

                        <td>{{ $diagnosis->plant }}</td>

                        <td>
                            {{ $diagnosis->predicted_disease ?? 'Belum tersedia' }}
                        </td>

                        <td>
                            @if ($diagnosis->confidence !== null)
                                {{ number_format((float) $diagnosis->confidence, 2) }}
                            @else
                                —
                            @endif
                        </td>

                        <td>
                            @switch($diagnosis->status)
                                @case('completed')
                                    <span class="badge text-bg-success">
                                        Selesai
                                    </span>
                                    @break

                                @case('pending')
                                    <span class="badge text-bg-warning">
                                        Diproses
                                    </span>
                                    @break

                                @case('failed')
                                    <span class="badge text-bg-danger">
                                        Gagal
                                    </span>
                                    @break

                                @default
                                    <span class="badge text-bg-secondary">
                                        {{ $diagnosis->status }}
                                    </span>
                            @endswitch
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="bi bi-clipboard2-pulse fs-4 d-block mb-2"></i>
                                Belum ada riwayat diagnosis.
                                <br>
                                Mulai pemeriksaan untuk melihat hasilnya di sini.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<div class="articles-heading">
    <div>
        <h2>Artikel Edukasi Pilihan</h2>
        <p>Wawasan praktis untuk tanaman yang lebih sehat.</p>
    </div>
    <a href="{{ route('articles.index') }}" class="farmer-panel-link">Lihat semua →</a>
</div>

<section class="articles-grid">
    @forelse ($latestArticles as $article)
        <article class="article-card">
            <div class="article-image">
                @if ($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}"
                         alt="{{ $article->title }}" loading="lazy">
                @else
                    <div class="article-image-placeholder">
                        <i class="bi bi-flower1"></i>
                    </div>
                @endif

                @if ($article->category)
                    <span class="article-category">{{ $article->category }}</span>
                @endif
            </div>

            <div class="article-body">
                <div class="article-date">
                    <i class="bi bi-calendar3"></i>
                    {{ $article->created_at->format('d M Y') }}
                </div>

                <h3>{{ $article->title }}</h3>
                <p>{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 100) }}</p>

                <a href="{{ route('articles.show', $article) }}" class="article-read">
                    Baca selengkapnya <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </article>
    @empty
        <div class="articles-empty">
            <i class="bi bi-journal-text"></i>
            <h3>Belum ada artikel edukasi</h3>
            <p>Artikel yang diterbitkan admin akan tampil di sini.</p>
        </div>
    @endforelse
</section>
@endsection
