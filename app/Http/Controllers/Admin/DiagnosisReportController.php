<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Diagnosis;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiagnosisReportController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'plant' => ['nullable', 'string', 'max:50'],
            'result' => ['nullable', 'in:healthy,action,pending,failed'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        // Query dasar dari database
        $query = Diagnosis::with('user');

        // Filter jenis tanaman
        if ($request->filled('plant')) {
            $query->where('plant', $request->plant);
        }

        // Filter hasil diagnosis dan status
        if ($request->result === 'healthy') {
            $query->where('predicted_disease', 'Tanaman Sehat')
                ->where('status', 'completed');
        } elseif ($request->result === 'action') {
            $query->where('status', 'completed')
                ->whereNotNull('predicted_disease')
                ->where('predicted_disease', '!=', 'Tanaman Sehat');
        } elseif ($request->result === 'pending') {
            $query->where('status', 'pending');
        } elseif ($request->result === 'failed') {
            $query->where('status', 'failed');
        }

        // Filter tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Ringkasan berdasarkan filter yang sama
        $summaryQuery = clone $query;

        $total = (clone $summaryQuery)->count();

        $healthy = (clone $summaryQuery)
            ->where('predicted_disease', 'Tanaman Sehat')
            ->where('status', 'completed')
            ->count();

        $needsAction = (clone $summaryQuery)
            ->where('status', 'completed')
            ->whereNotNull('predicted_disease')
            ->where('predicted_disease', '!=', 'Tanaman Sehat')
            ->count();

        $pending = (clone $summaryQuery)
            ->where('status', 'pending')
            ->count();

        $failed = (clone $summaryQuery)
            ->where('status', 'failed')
            ->count();

        $summary = [
            'total' => $total,
            'healthy' => $healthy,
            'needs_action' => $needsAction,
            'pending' => $pending,
            'failed' => $failed,
            'healthy_percent' => $total
                ? round($healthy / $total * 100)
                : 0,
            'action_percent' => $total
                ? round($needsAction / $total * 100)
                : 0,
        ];

        // Distribusi diagnosis per tanaman
        $distribution = (clone $summaryQuery)
            ->selectRaw('plant, COUNT(*) as count')
            ->groupBy('plant')
            ->orderBy('plant')
            ->get();

        // Daftar tanaman yang benar-benar ada di database
        $plants = Diagnosis::query()
            ->select('plant')
            ->distinct()
            ->orderBy('plant')
            ->pluck('plant');

        // Data tabel laporan
        $diagnoses = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reports.diagnoses', compact(
            'diagnoses',
            'summary',
            'distribution',
            'plants'
        ));
    }
}
