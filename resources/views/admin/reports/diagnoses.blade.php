@extends('layouts.admin')

@section('title', 'Laporan Diagnosis')
@section('header_title', 'Laporan Diagnosis')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-reports.css') }}">
@endpush

@section('content')
<div class="report-page">
    <div class="report-heading">
        <div>
            <h1>Laporan Diagnosis</h1>
            <p>Analisis distribusi dan rincian diagnosis pengguna dalam satu tampilan.</p>
        </div>
    </div>

    <form action="{{ route('admin.reports.diagnoses') }}"
          method="GET" class="report-filters">

        <div class="date-filter">
            <label for="start_date">Dari</label>
            <input type="date" id="start_date" name="start_date"
                    value="{{ request('start_date') }}">
            <span>—</span>
            <label for="end_date">Sampai</label>
            <input type="date" id="end_date" name="end_date"
                   value="{{ request('end_date') }}">
        </div>

        <select name="plant" aria-label="Filter tanaman">
            <option value="">Semua tanaman</option>

            @foreach ($plants as $plant)
                <option value="{{ $plant }}"
                    @selected(request('plant') === $plant)>
                    {{ $plant }}
                </option>
            @endforeach
        </select>

        <select name="result" aria-label="Filter hasil">
            <option value="">Semua hasil</option>

            <option value="healthy" @selected(request('result') === 'healthy')>
                Tanaman sehat
            </option>

            <option value="action" @selected(request('result') === 'action')>
                Perlu tindakan
            </option>

            <option value="pending" @selected(request('result') === 'pending')>
                Menunggu proses
            </option>

            <option value="failed" @selected(request('result') === 'failed')>
                Gagal
            </option>
        </select>

        <button type="submit" class="report-filter-button">
            Terapkan Filter
        </button>
        <a href="{{ route('admin.reports.diagnoses') }}" class="report-reset">
            Reset
        </a>
    </form>

    <div class="report-overview">
        <section class="report-card distribution-card">
            <div class="report-card-heading">
                <div>
                    <h2>Distribusi Diagnosis</h2>
                    <p>Jumlah diagnosis tanaman</p>
                </div>
                <span class="mockup-badge">Mockup</span>
            </div>

            @php
                $maxCount = max(1, (int) $distribution->max('count'));
            @endphp

            <div class="chart">
                @forelse ($distribution as $item)
                    <div class="chart-column">
                        <strong>{{ $item->count }}</strong>

                        <div class="chart-bar-area">
                            <div
                                class="chart-bar"
                                style="height: {{ max(4, ($item->count / $maxCount) * 100) }}%">
                            </div>
                        </div>

                        <span>{{ $item->plant }}</span>
                    </div>
                @empty
                    <p class="text-muted">Belum ada data diagnosis.</p>
                @endforelse
            </div>
        </section>

        <section class="report-card summary-card">
            <h2>Ringkasan Hasil</h2>

            <div class="summary-grid">
                <div class="summary-box healthy-box">
                    <span>Tanaman sehat</span>
                    <strong>{{ $summary['healthy_percent'] }}%</strong>
                    <small>{{ $summary['healthy'] }} dari {{ $summary['total'] }} diagnosis</small>
                </div>

                <div class="summary-box action-box">
                    <span>Perlu tindakan</span>
                    <strong>{{ $summary['action_percent'] }}%</strong>
                    <small>{{ $summary['needs_action'] }} dari {{ $summary['total'] }} diagnosis</small>
                </div>
            </div>

            <p class="report-note">
                Menunggu proses: {{ $summary['pending'] }} |
                Gagal: {{ $summary['failed'] }}
            </p>
        </section>
    </div>

    <section class="report-card report-table-card">
        <div class="report-table-wrap">
            <table class="report-table">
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
                    @forelse ($diagnoses as $item)
                        <tr>
                            <td>
                                {{ $item->created_at?->translatedFormat('d M Y, H:i') ?? '—' }}
                            </td>

                            <td>
                                <strong>{{ $item->user?->name ?? 'Pengguna dihapus' }}</strong>
                            </td>

                            <td>
                                <strong>{{ $item->plant }}</strong>
                            </td>

                            <td>
                                {{ $item->predicted_disease ?? 'Belum tersedia' }}
                            </td>

                            <td>
                                {{ $item->confidence !== null
                                    ? number_format((float) $item->confidence, 2)
                                    : '—' }}
                            </td>

                            <td>
                                @if ($item->status === 'completed')
                                    <span class="status-pill status-healthy">Selesai</span>
                                @elseif ($item->status === 'pending')
                                    <span class="status-pill status-care">Menunggu</span>
                                @elseif ($item->status === 'failed')
                                    <span class="status-pill status-action">Gagal</span>
                                @else
                                    <span class="status-pill">{{ $item->status }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-report">
                                Belum ada data diagnosis untuk filter tersebut.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">
            {{ $diagnoses->links() }}
        </div>
    </section>
</div>
@endsection
