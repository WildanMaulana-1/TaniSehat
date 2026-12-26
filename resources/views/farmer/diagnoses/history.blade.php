@extends('layouts.farmer')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Riwayat Diagnosis</h2>
            <p class="text-muted mb-0">
                Daftar hasil pemeriksaan tanaman yang pernah dilakukan.
            </p>
        </div>

        <a href="{{ route('farmer.diagnoses.create') }}"
           class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>
            Diagnosis Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($diagnoses->isEmpty())
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <i class="bi bi-clipboard2-pulse display-4 text-muted"></i>
                <h5 class="mt-3">Belum Ada Riwayat Diagnosis</h5>
                <p class="text-muted">
                    Silakan unggah foto tanaman untuk memulai diagnosis.
                </p>
                <a href="{{ route('farmer.diagnoses.create') }}"
                   class="btn btn-success">
                    Mulai Diagnosis
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($diagnoses as $diagnosis)
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        @if ($diagnosis->image_path)
                            <img
                                src="{{ asset('storage/' . $diagnosis->image_path) }}"
                                alt="Foto tanaman {{ $diagnosis->plant }}"
                                class="card-img-top"
                                style="height: 220px; object-fit: cover;"
                            >
                        @endif

                        <div class="card-body">
                            <div class="d-flex justify-content-between
                                        align-items-start gap-2 mb-3">
                                <h5 class="card-title fw-bold mb-0">
                                    {{ $diagnosis->plant }}
                                </h5>

                                @if ($diagnosis->status === 'completed')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif ($diagnosis->status === 'failed')
                                    <span class="badge bg-danger">Gagal</span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>
                                @endif
                            </div>

                            <p class="small text-muted">
                                {{ $diagnosis->created_at->format('d-m-Y H:i') }}
                            </p>

                            <hr>

                            <h6 class="fw-semibold">Hasil Diagnosis AI</h6>

                            @if ($diagnosis->predicted_disease)
                                <p class="mb-3">
                                    {{ $diagnosis->predicted_disease }}
                                </p>
                            @elseif ($diagnosis->status === 'failed')
                                <p class="text-danger">
                                    Diagnosis belum berhasil. Silakan coba
                                    kembali dengan foto yang jelas.
                                </p>
                            @else
                                <p class="text-muted">
                                    Hasil penyakit belum tersedia.
                                </p>
                            @endif

                            @if (!is_null($diagnosis->confidence))
                                <p>
                                    <strong>Confidence:</strong>
                                    {{ $diagnosis->confidence }}%
                                </p>
                            @endif

                            @if ($diagnosis->recommendation)
                                <h6 class="fw-semibold mt-3">
                                    Saran Penanganan
                                </h6>

                                <div class="small"
                                     style="white-space: pre-line;">{{ $diagnosis->recommendation }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $diagnoses->links() }}
        </div>
    @endif
</div>
@endsection
