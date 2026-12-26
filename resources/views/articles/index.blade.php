
@extends('layouts.farmer')

@section('title', 'Artikel Edukasi Pertanian')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/articles.css') }}">
@endpush

@section('content')
<div class="articles-page">

    <div class="articles-heading">
        <h1>Artikel Edukasi Pertanian</h1>
        <p>Informasi terpercaya dan praktis untuk membantu perawatan tanaman Anda.</p>
    </div>

    <form action="{{ route('articles.index') }}"
          method="GET"
          class="articles-toolbar">

        <div class="articles-search">
            <i class="bi bi-search"></i>
            <input type="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari topik pertanian..."
                   aria-label="Cari artikel">
        </div>

        <select name="category"
                class="articles-category"
                aria-label="Filter kategori"
                onchange="this.form.submit()">
            <option value="">Semua kategori</option>

            @foreach ($categories as $item)
                <option value="{{ $item }}"
                    {{ $category === $item ? 'selected' : '' }}>
                    {{ $item }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="articles-search-button">
            Cari
        </button>
    </form>

    <div class="articles-result-info">
        <span>
            {{ $articles->total() }} artikel ditemukan
        </span>

        @if ($search !== '' || $category !== '')
            <a href="{{ route('articles.index') }}">Hapus filter</a>
        @endif
    </div>

    <div class="articles-grid">
        @forelse ($articles as $article)
            <article class="article-card">

                <a href="{{ route('articles.show', $article) }}"
                   class="article-image-link"
                   aria-label="Baca {{ $article->title }}">

                    @if ($article->image)
                        <img
                            src="{{ asset('storage/' . $article->image) }}"
                            alt="{{ $article->title }}"
                            class="article-image"
                            loading="lazy">
                    @else
                        <div class="article-image-placeholder">
                            <i class="bi bi-flower1"></i>
                        </div>
                    @endif

                    @if ($article->category)
                        <span class="article-category-badge">
                            {{ $article->category }}
                        </span>
                    @endif
                </a>

                <div class="article-card-body">

                    <div class="article-meta">
                        <i class="bi bi-calendar3"></i>
                        <span>{{ $article->created_at->format('d M Y') }}</span>
                        <span class="article-meta-dot">·</span>
                        <span>Artikel edukasi</span>
                    </div>

                    <h2>
                        <a href="{{ route('articles.show', $article) }}">
                            {{ $article->title }}
                        </a>
                    </h2>

                    <p class="article-excerpt">
                        {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                    </p>

                    <a href="{{ route('articles.show', $article) }}"
                       class="article-read-more">
                        Baca Selengkapnya
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </article>
        @empty
            <div class="articles-empty">
                <i class="bi bi-journal-x"></i>
                <h2>Artikel belum ditemukan</h2>
                <p>
                    Coba kata kunci lain atau pilih kategori yang berbeda.
                </p>
                <a href="{{ route('articles.index') }}">
                    Tampilkan semua artikel
                </a>
            </div>
        @endforelse
    </div>

    @if ($articles->hasPages())
        <div class="articles-pagination">
            {{ $articles->links() }}
        </div>
    @endif

</div>
@endsection
