
@extends('layouts.farmer')

@section('title', $article->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/articles.css') }}">
@endpush

@section('content')
<div class="article-detail-page">

    <a href="{{ route('articles.index') }}" class="article-back-link">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Artikel Edukasi
    </a>

    <article class="article-detail-card">

        @if ($article->image)
            <img
                src="{{ asset('storage/' . $article->image) }}"
                alt="{{ $article->title }}"
                class="article-detail-image">
        @else
            <div class="article-detail-placeholder">
                <i class="bi bi-flower1"></i>
            </div>
        @endif

        <div class="article-detail-content">

            @if ($article->category)
                <span class="article-category-badge article-detail-badge">
                    {{ $article->category }}
                </span>
            @endif

            <h1>{{ $article->title }}</h1>

            <div class="article-detail-meta">
                <span>
                    <i class="bi bi-calendar3"></i>
                    {{ $article->created_at->format('d M Y') }}
                </span>

                <span>
                    <i class="bi bi-person"></i>
                    Tim Edukasi TaniSehat
                </span>
            </div>

            @if ($article->excerpt)
                <p class="article-detail-excerpt">
                    {{ $article->excerpt }}
                </p>
            @endif

            <div class="article-detail-body">
                {!! nl2br(e($article->content)) !!}
            </div>

            <div class="article-detail-footer">
                <a href="{{ route('articles.index') }}"
                   class="article-back-button">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke daftar artikel
                </a>
            </div>

        </div>
    </article>

</div>
@endsection
