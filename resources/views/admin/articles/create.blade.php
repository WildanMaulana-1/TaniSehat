
@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('header_title', 'Tambah Artikel')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-articles.css') }}">
@endpush

@section('content')
<div class="article-page">
    <div class="article-heading">
        <div>
            <h1>Tambah Artikel</h1>
            <p>Buat konten edukasi baru untuk petani.</p>
        </div>

        <a href="{{ route('admin.articles.index') }}" class="article-back-button">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="article-alert article-alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.articles.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="article-form">
        @csrf

        <div class="article-form-group">
            <label for="title">Judul Artikel <span>*</span></label>
            <input id="title" name="title" type="text"
                   value="{{ old('title') }}"
                   placeholder="Contoh: Cara Merawat Tanaman Padi"
                   required>
        </div>

        <div class="article-form-row">
            <div class="article-form-group">
                <label for="category">Kategori <span>*</span></label>
                <input id="category" name="category" type="text"
                       value="{{ old('category') }}"
                       placeholder="Contoh: Penyakit Padi"
                       required>
            </div>

            <div class="article-form-group">
                <label for="status">Status <span>*</span></label>
                <select id="status" name="status" required>
                    <option value="draft" @selected(old('status', 'draft') === 'draft')>
                        Draft
                    </option>
                    <option value="published" @selected(old('status') === 'published')>
                        Dipublikasikan
                    </option>
                </select>
            </div>
        </div>

        <div class="article-form-group">
            <label for="image">Gambar Artikel</label>
            <input id="image" name="image" type="file"
                   accept="image/*">
            <small>Format gambar yang didukung oleh validasi: JPG, PNG, atau gambar lain yang valid. Maksimal 2 MB.</small>
        </div>

        <div class="article-form-group">
            <label for="excerpt">Ringkasan Artikel</label>
            <textarea id="excerpt" name="excerpt" rows="3"
                      placeholder="Tuliskan ringkasan singkat artikel...">{{ old('excerpt') }}</textarea>
        </div>

        <div class="article-form-group">
            <label for="content">Isi Artikel <span>*</span></label>
            <textarea id="content" name="content" rows="10"
                      placeholder="Tuliskan isi artikel lengkap..." required>{{ old('content') }}</textarea>
        </div>

        <div class="article-form-actions">
            <a href="{{ route('admin.articles.index') }}" class="article-back-button">
                Batal
            </a>

            <button type="submit" class="article-btn-primary">
                <i class="bi bi-check-circle"></i> Simpan Artikel
            </button>
        </div>
    </form>
</div>
@endsection
