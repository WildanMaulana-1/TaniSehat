@extends('layouts.farmer')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid profile-page">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Profil Saya</h4>
        <p class="text-muted small mb-0">
            Kelola informasi akun dan data pribadi Anda.
        </p>
    </div>

    @if (session('status'))
        <div class="alert alert-success">
            Profil berhasil diperbarui.
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- Informasi akun --}}
        <div class="col-lg-4">
            <div class="card profile-card h-100">
                <div class="card-body text-center p-4">

                    <div class="profile-avatar mx-auto mb-3">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <h5 class="fw-bold mb-1">
                        {{ $user->name }}
                    </h5>

                    <p class="text-muted small mb-3">
                        {{ $user->email }}
                    </p>

                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                        <i class="bi bi-person-check me-1"></i>
                        Petani
                    </span>

                    <hr class="my-4">

                    <div class="text-start profile-info">
                        <div class="mb-3">
                            <small class="text-muted d-block">Role Akun</small>
                            <strong>Petani</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block">Tanggal Bergabung</small>
                            <strong>
                                {{ $user->created_at?->format('d M Y') ?? '-' }}
                            </strong>
                        </div>

                        <div>
                            <small class="text-muted d-block">Status Akun</small>
                            <strong class="text-success">
                                <i class="bi bi-circle-fill me-1 small"></i>
                                Aktif
                            </strong>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Form edit profil --}}
        <div class="col-lg-8">
            <div class="card profile-card">
                <div class="card-body p-4">

                    <div class="mb-4">
                        <h5 class="fw-bold mb-1">Informasi Pribadi</h5>
                        <p class="text-muted small">
                            Perbarui informasi akun TaniSehat Anda.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                value="{{ old('name', $user->name) }}"
                                required
                                autocomplete="name"
                            >
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                Alamat Email
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                autocomplete="username"
                            >
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

            <div class="card profile-card mt-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-2">Keamanan Akun</h5>
                    <p class="text-muted small mb-0">
                        Pastikan alamat email dan informasi akun Anda selalu terbaru.
                        Jaga kerahasiaan kata sandi untuk melindungi akun TaniSehat.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.profile-page {
    max-width: 1200px;
}

.profile-card {
    border: 1px solid #e5ebe6;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0, 0, 0, .035);
}

.profile-avatar {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e8f5e9;
    color: #198754;
    font-size: 42px;
}

.profile-info {
    line-height: 1.6;
}

.profile-page .form-control {
    min-height: 44px;
    border-radius: 8px;
    border-color: #dce5de;
}

.profile-page .form-control:focus {
    border-color: #198754;
    box-shadow: 0 0 0 .2rem rgba(25, 135, 84, .12);
}

@media (max-width: 576px) {
    .profile-page .card-body {
        padding: 20px !important;
    }
}
</style>
@endpush
