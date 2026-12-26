@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Ruang Kerja Admin')

@section('content')
<div class="page-heading">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Ringkasan aktivitas dan statistik aktual platform TaniSehat.</p>
    </div>

    <div class="date-chip">
        <i class="bi bi-calendar3 me-1"></i>
        {{ now()->translatedFormat('d M Y') }}
    </div>
</div>

{{-- Statistik database --}}
<div class="stats-grid">

    <div class="stat-card">
        <div>
            <div class="stat-label">Total Pengguna</div>
            <div class="stat-number">
                {{ number_format($totalUsers, 0, ',', '.') }}
            </div>
            <div class="stat-note">
                <strong>{{ $totalFarmers }} Petani</strong>
                · {{ $totalAdmins }} Admin
            </div>
        </div>
        <div class="stat-icon">
            <i class="bi bi-people"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Total Diagnosis</div>
            <div class="stat-number">
                {{ number_format($totalDiagnoses, 0, ',', '.') }}
            </div>
            <div class="stat-note">
                <strong>{{ $completedDiagnoses }} Selesai</strong>
                · {{ $pendingDiagnoses }} Menunggu
            </div>
        </div>
        <div class="stat-icon green">
            <i class="bi bi-activity"></i>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Total Artikel</div>
            <div class="stat-number">
                {{ number_format($totalArticles, 0, ',', '.') }}
            </div>
            <div class="stat-note">
                <strong>Artikel</strong> · seluruh data artikel
            </div>
        </div>
        <div class="stat-icon orange">
            <i class="bi bi-journal-text"></i>
        </div>
    </div>

</div>

<div class="dashboard-grid">

    {{-- Grafik diagnosis --}}
    <section class="panel-card">
        <div class="panel-header">
            <div>
                <h2>Diagnosis per Jenis Tanaman</h2>
                <p>Jumlah diagnosis berdasarkan data database</p>
            </div>
            <span class="status-badge info">Data aktual</span>
        </div>

        <div class="panel-body">
            @php
                $maxDiagnosis = max(
                    1,
                    (int) $diagnosesByPlant->max('total')
                );
            @endphp

            <div class="chart">
                @forelse ($diagnosesByPlant as $item)
                    <div class="chart-column">
                        <span class="chart-value">
                            {{ $item->total }}
                        </span>

                        <div
                            class="chart-bar"
                            style="height: {{ max(4, ($item->total / $maxDiagnosis) * 100) }}%">
                        </div>

                        <span>{{ $item->plant }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted w-100 py-5">
                        <i class="bi bi-bar-chart fs-2"></i>
                        <p class="mb-0 mt-2">
                            Belum ada data diagnosis.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Aktivitas terbaru --}}
    <section class="panel-card">
        <div class="panel-header">
            <div>
                <h2>Aktivitas Terbaru</h2>
                <p>Data artikel, diagnosis, dan pengguna terbaru</p>
            </div>
        </div>

        <div class="panel-body">
            <div class="activity-list">

                {{-- Artikel terbaru --}}
                @forelse ($latestArticles->take(2) as $article)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-journal-check"></i>
                        </div>

                        <div>
                            <strong>Artikel: {{ $article->title }}</strong>
                            <p>
                                {{ $article->created_at?->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-journal"></i>
                        </div>
                        <div>
                            <strong>Belum ada artikel</strong>
                            <p>Aktivitas artikel akan muncul setelah tersedia.</p>
                        </div>
                    </div>
                @endforelse

                {{-- Diagnosis terbaru --}}
                @forelse ($latestDiagnoses->take(2) as $diagnosis)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-activity"></i>
                        </div>

                        <div>
                            <strong>
                                Diagnosis {{ $diagnosis->plant }}
                            </strong>
                            <p>
                                {{ $diagnosis->user?->name ?? 'Pengguna dihapus' }}
                                · {{ $diagnosis->created_at?->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-activity"></i>
                        </div>
                        <div>
                            <strong>Belum ada diagnosis</strong>
                            <p>Belum ada aktivitas diagnosis petani.</p>
                        </div>
                    </div>
                @endforelse

                {{-- Pengguna terbaru --}}
                @forelse ($latestUsers->take(2) as $user)
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>

                        <div>
                            <strong>Pengguna {{ $user->name }} terdaftar</strong>
                            <p>
                                {{ $user->created_at?->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <strong>Belum ada pengguna</strong>
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

</div>

{{-- Diagnosis terbaru --}}
<section class="panel-card">
    <div class="panel-header">
        <div>
            <h2>Diagnosis Terbaru</h2>
            <p>Riwayat diagnosis yang tersimpan di database</p>
        </div>

        <a href="{{ route('admin.reports.diagnoses') }}"
           class="table-action">
            Buka laporan
        </a>
    </div>

    <div class="table-wrap">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>NAMA PETANI</th>
                    <th>TANAMAN</th>
                    <th>HASIL PREDIKSI</th>
                    <th>KEYAKINAN</th>
                    <th>STATUS</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($latestDiagnoses as $diagnosis)
                    <tr>
                        <td>
                            {{ $diagnosis->created_at?->translatedFormat('d M Y, H:i') ?? '—' }}
                        </td>

                        <td>
                            <strong>
                                {{ $diagnosis->user?->name ?? 'Pengguna dihapus' }}
                            </strong>
                        </td>

                        <td>{{ $diagnosis->plant }}</td>

                        <td>
                            {{ $diagnosis->predicted_disease ?? 'Belum tersedia' }}
                        </td>

                        <td>
                            {{ $diagnosis->confidence !== null
                                ? number_format((float) $diagnosis->confidence, 2)
                                : '—' }}
                        </td>

                        <td>
                            @if ($diagnosis->status === 'completed')
                                <span class="status-badge success">
                                    Selesai
                                </span>
                            @elseif ($diagnosis->status === 'pending')
                                <span class="status-badge warning">
                                    Menunggu
                                </span>
                            @elseif ($diagnosis->status === 'failed')
                                <span class="status-badge danger">
                                    Gagal
                                </span>
                            @else
                                <span class="status-badge">
                                    {{ $diagnosis->status }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            Belum ada data diagnosis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
