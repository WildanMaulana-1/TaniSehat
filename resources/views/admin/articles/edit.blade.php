@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Edit Artikel</h2>
            <p class="text-muted mb-0">Perbarui informasi artikel edukasi.</p>
        </div>

        <a href="{{ route('admin.articles.index') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data artikel:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.articles.update', $article) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">
                        Judul Artikel *
                    </label>
                    <input type="text"
                           id="title"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $article->title) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label fw-semibold">
                        Kategori *
                    </label>
                    <select id="category" name="category"
                            class="form-select" required>
                        @foreach ([
                            'Penyakit Tanaman',
                            'Hama Tanaman',
                            'Perawatan Tanaman',
                            'Pencegahan',
                            'Tips Pertanian'
                        ] as $category)
                            <option value="{{ $category }}"
                                @selected(old('category', $article->category) === $category)>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label fw-semibold">
                        Ganti Gambar (opsional)
                    </label>

                    @if ($article->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $article->image) }}"
                                 alt="Gambar artikel"
                                 style="max-width: 220px; max-height: 160px; object-fit: cover;"
                                 class="rounded border">
                        </div>
                    @endif

                    <input type="file" id="image" name="image"
                           class="form-control" accept="image/*">
                    <div class="form-text">
                        Kosongkan jika ingin mempertahankan gambar saat ini. Maksimal 2 MB.
                    </div>
                </div>

                <div class="mb-3">
                    <label for="excerpt" class="form-label fw-semibold">
                        Ringkasan
                    </label>
                    <textarea id="excerpt" name="excerpt" rows="3"
                              maxlength="1000"
                              class="form-control">{{ old('excerpt', $article->excerpt) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">
                        Isi Artikel *
                    </label>
                    <textarea id="content" name="content" rows="10"
                              class="form-control"
                              required>{{ old('content', $article->content) }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label fw-semibold">
                        Status *
                    </label>
                    <select id="status" name="status"
                            class="form-select" required>
                        <option value="draft"
                            @selected(old('status', $article->status) === 'draft')>
                            Draft
                        </option>
                        <option value="published"
                            @selected(old('status', $article->status) === 'published')>
                            Terbit
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.articles.index') }}"
                   class="btn btn-light border">
                    Batal
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
