@extends('layouts.dashboard')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="fw-bold mb-1">Detail Artikel</h2>
            <p class="text-muted mb-0">Informasi lengkap artikel edukasi.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.articles.edit', $article) }}"
               class="btn btn-warning">
                Edit Artikel
            </a>
            <a href="{{ route('admin.articles.index') }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            @if ($article->image)
                <img src="{{ asset('storage/' . $article->image) }}"
                     alt="Gambar {{ $article->title }}"
                     class="img-fluid rounded mb-4"
                     style="max-height: 350px; object-fit: cover;">
            @endif

            <div class="mb-3">
                <span class="badge text-bg-success">
                    {{ $article->category }}
                </span>

                @if ($article->status === 'published')
                    <span class="badge text-bg-success">Terbit</span>
                @else
                    <span class="badge text-bg-secondary">Draft</span>
                @endif
            </div>

            <h1 class="fw-bold mb-3">{{ $article->title }}</h1>

            <p class="text-muted">
                Penulis: {{ $article->user->name ?? '-' }}
                &bull;
                Dibuat: {{ $article->created_at->format('d M Y, H:i') }}
            </p>

            @if ($article->excerpt)
                <div class="alert alert-light border">
                    <strong>Ringkasan</strong>
                    <p class="mb-0 mt-2">{{ $article->excerpt }}</p>
                </div>
            @endif

            <hr>

            <div style="white-space: pre-line; line-height: 1.8;">{{ $article->content }}</div>

        </div>
    </div>
</div>
@endsection
