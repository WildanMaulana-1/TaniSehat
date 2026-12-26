@extends('layouts.admin')

@section('title', 'Manajemen Tanaman')
@section('header_title', 'Manajemen Tanaman')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-plants.css') }}">
@endpush

@section('content')
<div class="plants-page">

    <div class="plants-heading">
        <div>
            <h1>Manajemen Tanaman</h1>
            <p>Kelola daftar tanaman yang tersedia di platform TaniSehat.</p>
        </div>

        <a href="{{ route('admin.plants.create') }}" class="plant-primary-btn">
            <i class="bi bi-plus-lg"></i>
            Tambah Tanaman
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="plant-stats">
        <div class="plant-stat-card">
            <span>Total Tanaman</span>
            <strong>{{ $totalPlants }}</strong>
        </div>
        <div class="plant-stat-card">
            <span>Tanaman Aktif</span>
            <strong>{{ $activePlants }}</strong>
        </div>
        <div class="plant-stat-card">
            <span>Tanaman Nonaktif</span>
            <strong>{{ $inactivePlants }}</strong>
        </div>
    </div>

    <div class="plant-panel">
        <form action="{{ route('admin.plants.index') }}"
              method="GET" class="plant-search">
            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari nama tanaman atau nama ilmiah...">

            <button type="submit">
                <i class="bi bi-search"></i> Cari
            </button>

            @if ($search !== '')
                <a href="{{ route('admin.plants.index') }}">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table plant-table align-middle">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>TANAMAN</th>
                        <th>NAMA ILMIAH</th>
                        <th>STATUS</th>
                        <th>DIBUAT</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($plants as $plant)
                        <tr>
                            <td>{{ $plants->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="plant-name-cell">
                                    @if ($plant->image)
                                        <img src="{{ asset('storage/' . $plant->image) }}"
                                             alt="{{ $plant->name }}">
                                    @else
                                        <div class="plant-placeholder">
                                            <i class="bi bi-flower1"></i>
                                        </div>
                                    @endif

                                    <strong>{{ $plant->name }}</strong>
                                </div>
                            </td>
                            <td>{{ $plant->scientific_name ?: '—' }}</td>
                            <td>
                                @if ($plant->is_active)
                                    <span class="plant-status active">Aktif</span>
                                @else
                                    <span class="plant-status inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>{{ $plant->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="plant-actions">
                                    <a href="{{ route('admin.plants.edit', $plant) }}"
                                       class="plant-edit-btn"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.plants.destroy', $plant) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus tanaman ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="plant-delete-btn"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-flower1 fs-2 d-block mb-2"></i>
                                Belum ada data tanaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="plant-pagination">
            {{ $plants->links() }}
        </div>
    </div>
</div>
@endsection