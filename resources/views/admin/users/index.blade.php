@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('header_title', 'Manajemen Pengguna')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-users.css') }}">
@endpush

@section('content')
<div class="users-page">

    <div class="users-heading">
        <div>
            <h1>Manajemen Pengguna</h1>
            <p>Kelola akun administrator dan petani yang terdaftar di TaniSehat.</p>
        </div>
    </div>

    {{-- Statistik pengguna --}}
    <section class="user-stat-grid">
        <div class="user-stat-card">
            <div class="user-stat-icon green">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <span>Total Pengguna</span>
                <strong>{{ $totalUsers }}</strong>
                <small>Seluruh akun terdaftar</small>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-icon blue">
                <i class="bi bi-person-check"></i>
            </div>
            <div>
                <span>Petani</span>
                <strong>{{ $totalFarmers }}</strong>
                <small>Akun pengguna petani</small>
            </div>
        </div>

        <div class="user-stat-card">
            <div class="user-stat-icon orange">
                <i class="bi bi-shield-check"></i>
            </div>
            <div>
                <span>Administrator</span>
                <strong>{{ $totalAdmins }}</strong>
                <small>Akun pengelola sistem</small>
            </div>
        </div>
    </section>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="users-alert success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="users-alert error">
            <i class="bi bi-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="users-alert error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Pencarian dan filter --}}
   
    <form action="{{ route('admin.users.index') }}"
        method="GET"
        class="users-filter">

        <div class="users-search">
            <i class="bi bi-search"></i>
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau email pengguna..."
                aria-label="Cari pengguna">
        </div>

        <select name="role" aria-label="Filter peran">
            <option value="">Semua peran</option>
            <option value="petani" @selected(request('role') === 'petani')>
                Petani
            </option>
            <option value="admin" @selected(request('role') === 'admin')>
                Administrator
            </option>
        </select>

        <label class="users-date-filter">
            <span>Dari tanggal</span>
            <input
                type="date"
                name="date_from"
                value="{{ request('date_from') }}"
                aria-label="Tanggal pendaftaran awal">
        </label>

        <label class="users-date-filter">
            <span>Sampai tanggal</span>
            <input
                type="date"
                name="date_to"
                value="{{ request('date_to') }}"
                min="{{ request('date_from') }}"
                aria-label="Tanggal pendaftaran akhir">
        </label>

        <button type="submit" class="users-filter-button">
            <i class="bi bi-funnel"></i>
            Terapkan
        </button>

        <a href="{{ route('admin.users.index') }}" class="users-reset">
            Reset
        </a>
    </form>


    {{-- Tabel pengguna --}}
    <section class="users-table-card">
        <div class="users-table-heading">
            <div>
                <h2>Daftar Pengguna</h2>
                <p>{{ $users->total() }} akun ditemukan</p>
            </div>
        </div>

        <div class="users-table-wrap">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>PENGGUNA</th>
                        <th>EMAIL</th>
                        <th>PERAN</th>
                        <th>TERDAFTAR</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="user-identity">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <strong>{{ $user->name }}</strong>

                                        @if ($user->id === auth()->id())
                                            <small>Akun Anda</small>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="user-role {{ $user->role === 'admin' ? 'role-admin' : 'role-farmer' }}">
                                    <i class="bi {{ $user->role === 'admin' ? 'bi-shield-check' : 'bi-person' }}"></i>
                                    {{ $user->role === 'admin' ? 'Administrator' : 'Petani' }}
                                </span>
                            </td>

                            <td>
                                {{ $user->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                <span class="user-status">
                                    <span></span>
                                    Terdaftar
                                </span>
                            </td>

                            <td>
                                <div class="user-actions">
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.updateRole', $user) }}"
                                              method="POST"
                                              class="user-role-form">
                                            @csrf
                                            @method('PATCH')

                                            <select name="role"
                                                    aria-label="Ubah peran {{ $user->name }}"
                                                    onchange="if(confirm('Simpan perubahan peran pengguna ini?')) { this.form.submit(); } else { this.value = '{{ $user->role }}'; }">
                                                <option value="petani" @selected($user->role === 'petani')>
                                                    Petani
                                                </option>
                                                <option value="admin" @selected($user->role === 'admin')>
                                                    Admin
                                                </option>
                                            </select>
                                        </form>

                                        <form action="{{ route('admin.users.destroy', $user) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun {{ addslashes($user->name) }}?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="user-action-button delete"
                                                    aria-label="Hapus {{ $user->name }}"
                                                    title="Hapus pengguna">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="self-account">Akun aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="users-empty">
                                <i class="bi bi-people"></i>
                                <strong>Pengguna tidak ditemukan</strong>
                                <span>Coba ubah kata pencarian atau filter peran.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="users-pagination">
                {{ $users->links() }}
            </div>
        @endif
    </section>

    <p class="users-footnote">
        <i class="bi bi-info-circle"></i>
        Perubahan peran langsung memengaruhi hak akses akun pengguna.
    </p>
</div>
@endsection
