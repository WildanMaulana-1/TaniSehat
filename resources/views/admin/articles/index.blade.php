@extends('layouts.admin')

@section('title', 'Manajemen Artikel')
@section('header_title', 'Manajemen Artikel')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-articles.css') }}">
@endpush

@section('content')
<div class="article-page">

    {{-- Judul dan tombol tambah --}}
    <div class="article-heading">
        <div>
            <h1>Manajemen Artikel</h1>
            <p>Kelola konten edukasi yang ditampilkan kepada petani.</p>
        </div>

        <a href="{{ route('admin.articles.create') }}"
           class="article-btn-primary">
            <i class="bi bi-file-earmark-plus"></i>
            Tambah Artikel
        </a>
    </div>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="article-alert article-alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- Pencarian dan filter --}}
    <form action="{{ route('admin.articles.index') }}"
          method="GET"
          class="article-filter-bar">

       <div class="article-search">
            <i class="bi bi-search"></i>
            <input
                type="search"
                name="search"
                placeholder="Cari judul artikel..."
                value="{{ request('search') }}"
            >
        </div>

        <select name="category" aria-label="Filter kategori"
                onchange="this.form.submit()">
            <option value="">Semua kategori</option>

            @foreach ($categories as $category)
                <option value="{{ $category }}"
                    @selected(request('category') === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>

        <select name="status" aria-label="Filter status"
                onchange="this.form.submit()">
            <option value="">Semua status</option>
            <option value="published"
                @selected(request('status') === 'published')>
                Dipublikasikan
            </option>
            <option value="draft"
                @selected(request('status') === 'draft')>
                Draft
            </option>
        </select>

        <button type="submit" class="article-search-submit">
            Cari
        </button>

        @if (request()->hasAny(['search', 'category', 'status']))
            <a href="{{ route('admin.articles.index') }}"
               class="article-reset">
                Reset
            </a>
        @endif
    </form>

    {{-- Tabel artikel --}}
    <div class="article-table-card">
        <div class="article-table-wrap">
            <table class="article-table">
                <thead>
                    <tr>
                        <th>ARTIKEL</th>
                        <th>KATEGORI</th>
                        <th>TANGGAL</th>
                        <th>STATUS</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td>
                                <div class="article-title-cell">
                                    @if ($article->image)
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::url($article->image) }}"
                                            alt="{{ $article->title }}"
                                            class="article-thumbnail">
                                    @else
                                        <div class="article-thumbnail article-thumbnail-placeholder">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif

                                    <span>{{ $article->title }}</span>
                                </div>
                            </td>

                            <td>
                                <span class="article-category-text">
                                    {{ $article->category }}
                                </span>
                            </td>

                            <td>
                                <span class="article-date-text">
                                    {{ $article->created_at->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                @if ($article->status === 'published')
                                    <span class="article-status published">
                                        Dipublikasikan
                                    </span>
                                @else
                                    <span class="article-status draft">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="article-actions">
                                    <a
                                        href="{{ route('admin.articles.edit', $article) }}"
                                        class="article-action edit"
                                        title="Edit artikel"
                                        aria-label="Edit {{ $article->title }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.articles.destroy', $article) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="article-action delete"
                                                title="Hapus artikel"
                                                aria-label="Hapus {{ $article->title }}">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="article-empty">
                                    <i class="bi bi-journal-text"></i>
                                    <h3>Artikel belum tersedia</h3>
                                    <p>
                                        Coba ubah kata pencarian atau filter,
                                        atau tambahkan artikel baru.
                                    </p>

                                    <a href="{{ route('admin.articles.create') }}"
                                       class="article-btn-primary">
                                        <i class="bi bi-plus-lg"></i>
                                        Tambah Artikel
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($articles->hasPages())
            <div class="article-pagination">
                {{ $articles->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
