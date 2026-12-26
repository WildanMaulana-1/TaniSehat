
@extends('layouts.farmer')

@section('title', 'Deteksi Penyakit Tanaman')

@section('content')
<div class="diagnosis-page">
    <div class="diagnosis-heading">
        <div>
            <span class="diagnosis-eyebrow">
                <i class="bi bi-flower1"></i> TaniSehat
            </span>
            <h1>Deteksi Penyakit Tanaman</h1>
            <p>Unggah foto daun untuk memulai pemeriksaan tanaman Anda.</p>
        </div>
        <a href="{{ route('farmer.diagnoses.history') }}"
           class="btn-history">
            <i class="bi bi-clock-history"></i> Riwayat Diagnosis
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($diagnosis)
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4>Hasil Diagnosis AI</h4>

                <p>
                    <strong>Tanaman:</strong>
                    {{ $diagnosis->plant }}
                </p>

                <p>
                    <strong>Status:</strong>
                    @if ($diagnosis->status === 'completed')
                        <span class="badge bg-success">Selesai</span>
                    @elseif ($diagnosis->status === 'pending')
                        <span class="badge bg-warning text-dark">Sedang diproses</span>
                    @else
                        <span class="badge bg-danger">Gagal</span>
                    @endif
                </p>

                @if ($diagnosis->predicted_disease)
                    <p>
                        <strong>Penyakit terdeteksi:</strong>
                        {{ $diagnosis->predicted_disease }}
                    </p>
                @endif

                @if ($diagnosis->confidence !== null)
                    <p>
                        <strong>Tingkat keyakinan AI:</strong>
                        {{ $diagnosis->confidence }}%
                    </p>
                @endif

                @if ($diagnosis->recommendation)
                    <h5>Saran Penanganan</h5>
                    <div style="white-space: pre-line">{{ $diagnosis->recommendation }}</div>
                @endif

                <a href="{{ route('farmer.diagnoses.history') }}"
                class="btn btn-outline-success mt-3">
                    Lihat Riwayat Diagnosis
                </a>
            </div>
        </div>
    @endif

    <div class="diagnosis-grid">
        <section class="diagnosis-card">
            <form action="{{ route('farmer.diagnoses.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="diagnosisForm">
                @csrf

                <div class="step-heading">
                    <span class="step-number">1</span>
                    <div>
                        <h2>Pilih jenis tanaman</h2>
                        <p>Pilih tanaman yang ingin diperiksa.</p>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="plant" class="form-label">
                        Pilih Jenis Tanaman
                    </label>

                    <select name="plant" id="plant" class="form-select" required>
                        <option value="">-- Pilih Tanaman --</option>

                        @foreach ($plants as $plant)
                            <option value="{{ $plant->name }}"
                                {{ old('plant') == $plant->name ? 'selected' : '' }}>
                                {{ $plant->name }}

                                @if ($plant->scientific_name)
                                    ({{ $plant->scientific_name }})
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('plant')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="section-divider"></div>

                <div class="step-heading">
                    <span class="step-number">2</span>
                    <div>
                        <h2>Unggah foto daun</h2>
                        <p>Format JPG, JPEG, atau PNG · Maksimal 5 MB</p>
                    </div>
                </div>

                <input type="file"
                       name="image"
                       id="image"
                       class="d-none"
                       accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                       required>

                <label for="image" class="upload-area" id="uploadArea">
                    <div class="upload-icon">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>
                    <strong id="uploadTitle">
                        Tarik dan letakkan foto di sini
                    </strong>
                    <span id="uploadDescription">
                        atau klik untuk memilih gambar dari perangkat
                    </span>
                    <span class="upload-button">Pilih Gambar</span>
                </label>

                <div id="previewContainer" class="image-preview d-none">
                    <img id="imagePreview" src="" alt="Pratinjau foto tanaman">
                    <div class="preview-info">
                        <strong id="fileName"></strong>
                        <span id="fileSize"></span>
                        <button type="button" id="removeImage" class="remove-image">
                            <i class="bi bi-trash"></i> Hapus foto
                        </button>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('dashboard') }}" class="btn-cancel">
                        Batal
                    </a>
                    <button type="submit" class="btn-analyze" id="submitButton">
                        <i class="bi bi-clipboard2-pulse"></i>
                        Analisis dengan AI
                    </button>
                    <div id="analysisLoading" class="analysis-loading d-none"
                        role="status" aria-live="polite">
                        <div class="analysis-loading-spinner"></div>
                        <h3 id="loadingTitle">Sedang menganalisis foto...</h3>
                        <p id="loadingMessage">
                            AI sedang memeriksa gambar tanaman Anda. Mohon tunggu.
                        </p>
                        <div class="loading-progress">
                            <div class="loading-progress-bar"></div>
                        </div>
                        <small>
                            Pemeriksaan pertama mungkin membutuhkan waktu lebih lama
                            saat model AI sedang aktif kembali.
                        </small>
                    </div>
                </div>

                <p class="analysis-note">
                    <i class="bi bi-info-circle"></i>
                    Foto akan dianalisis menggunakan AI. Hasil pemeriksaan
                    akan ditampilkan di halaman ini dan tersimpan otomatis
                    di Riwayat Diagnosis.
                </p>
            </form>
        </section>

        <aside class="diagnosis-aside">
            <section class="info-card">
                <h3><i class="bi bi-camera"></i> Panduan foto yang baik</h3>
                <ul class="guide-list">
                    <li><span>1</span> Gunakan cahaya alami yang cukup.</li>
                    <li><span>2</span> Fokuskan kamera pada daun yang bermasalah.</li>
                    <li><span>3</span> Pastikan daun terlihat jelas dan tidak buram.</li>
                    <li><span>4</span> Foto daun dari jarak dekat.</li>
                </ul>
            </section>

            <section class="info-card warning-card">
                <h3><i class="bi bi-exclamation-circle"></i> Perlu diketahui</h3>
                <p>
                    Foto yang jelas membantu pemeriksaan. Hasil AI nantinya
                    merupakan perkiraan dan tidak selalu menggantikan
                    pemeriksaan ahli pertanian.
                </p>
            </section>
        </aside>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/farmer-diagnosis.css') }}">
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('image');
    const area = document.getElementById('uploadArea');
    const previewContainer = document.getElementById('previewContainer');
    const preview = document.getElementById('imagePreview');
    const title = document.getElementById('uploadTitle');
    const description = document.getElementById('uploadDescription');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const removeButton = document.getElementById('removeImage');
    const form = document.getElementById('diagnosisForm');
    const submitButton = document.getElementById('submitButton');

    let previewUrl = null;

    function clearPreview() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        input.value = '';
        preview.removeAttribute('src');
        previewContainer.classList.add('d-none');
        area.classList.remove('d-none');
        title.textContent = 'Tarik dan letakkan foto di sini';
        description.textContent = 'atau klik untuk memilih gambar dari perangkat';
    }

    function showFile(file) {
        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png'];

        if (!allowedTypes.includes(file.type)) {
            clearPreview();
            alert('Pilih gambar berformat JPG, JPEG, atau PNG.');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            clearPreview();
            alert('Ukuran foto maksimal 5 MB.');
            return;
        }

        if (previewUrl) URL.revokeObjectURL(previewUrl);

        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        fileName.textContent = file.name;
        fileSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
        previewContainer.classList.remove('d-none');
        area.classList.add('d-none');
    }

    input.addEventListener('change', function () {
        showFile(this.files[0]);
    });

    removeButton.addEventListener('click', clearPreview);

    area.addEventListener('dragover', function (event) {
        event.preventDefault();
        area.classList.add('dragging');
    });

    area.addEventListener('dragleave', function () {
        area.classList.remove('dragging');
    });

    area.addEventListener('drop', function (event) {
        event.preventDefault();
        area.classList.remove('dragging');

        const file = event.dataTransfer.files[0];
        if (!file) return;

        const transfer = new DataTransfer();
        transfer.items.add(file);
        input.files = transfer.files;
        showFile(file);
    });

    const loadingPanel = document.getElementById('analysisLoading');
    const loadingTitle = document.getElementById('loadingTitle');
    const loadingMessage = document.getElementById('loadingMessage');

    let isSubmitting = false;

    form.addEventListener('submit', function (event) {
        if (isSubmitting) {
            event.preventDefault();
            return;
        }

        if (!form.reportValidity()) {
            event.preventDefault();
            return;
        }

        const file = input.files[0];

        if (!file) {
            event.preventDefault();
            alert('Silakan pilih foto tanaman terlebih dahulu.');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            event.preventDefault();
            alert('Ukuran foto maksimal 5 MB.');
            return;
        }

        isSubmitting = true;

        submitButton.disabled = true;
        submitButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>' +
            'Memproses foto...';

        loadingPanel.classList.remove('d-none');
        loadingTitle.textContent = 'Menghubungkan ke AI...';
        loadingMessage.textContent =
            'Menyiapkan foto dan menunggu respons model AI.';

        window.setTimeout(function () {
            loadingTitle.textContent = 'AI sedang menganalisis...';
            loadingMessage.textContent =
                'Permintaan pertama mungkin lebih lama karena model perlu diaktifkan.';
        }, 4000);
    });

});
</script>
@endpush
