@extends('layouts.admin')

@section('title', 'Tambah Tanaman')
@section('header_title', 'Tambah Tanaman')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-plants.css') }}">
@endpush

@section('content')
<div class="plants-page">
    <div class="plants-heading">
        <div>
            <h1>Tambah Tanaman</h1>
            <p>Masukkan informasi tanaman baru ke database.</p>
        </div>
        <a href="{{ route('admin.plants.index') }}" class="plant-back-btn">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="plant-form-card">
        <form action="{{ route('admin.plants.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.plants.form', ['plant' => null])

            <div class="plant-form-actions">
                <a href="{{ route('admin.plants.index') }}" class="plant-back-btn">
                    Batal
                </a>
                <button type="submit" class="plant-primary-btn">
                    <i class="bi bi-save"></i> Simpan Tanaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection