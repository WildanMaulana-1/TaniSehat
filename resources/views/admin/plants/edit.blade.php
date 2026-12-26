@extends('layouts.admin')

@section('title', 'Edit Tanaman')
@section('header_title', 'Edit Tanaman')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-plants.css') }}">
@endpush

@section('content')
<div class="plants-page">
    <div class="plants-heading">
        <div>
            <h1>Edit Tanaman</h1>
            <p>Perbarui informasi {{ $plant->name }}.</p>
        </div>
        <a href="{{ route('admin.plants.index') }}" class="plant-back-btn">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="plant-form-card">
        <form action="{{ route('admin.plants.update', $plant) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.plants.form', ['plant' => $plant])

            <div class="plant-form-actions">
                <a href="{{ route('admin.plants.index') }}" class="plant-back-btn">
                    Batal
                </a>
                <button type="submit" class="plant-primary-btn">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection