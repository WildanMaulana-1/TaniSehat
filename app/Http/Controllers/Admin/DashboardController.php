<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Diagnosis;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::count();
        $totalDiagnoses = Diagnosis::count();

        $totalArticles = Article::count();

        $totalAdmins = User::where('role', 'admin')->count();
        $totalFarmers = User::where('role', 'petani')->count();

        // Grafik diagnosis berdasarkan tanaman
        $diagnosesByPlant = Diagnosis::query()
            ->selectRaw('plant, COUNT(*) as total')
            ->groupBy('plant')
            ->orderBy('plant')
            ->get();

        // Ringkasan status diagnosis
        $completedDiagnoses = Diagnosis::where('status', 'completed')->count();
        $pendingDiagnoses = Diagnosis::where('status', 'pending')->count();
        $failedDiagnoses = Diagnosis::where('status', 'failed')->count();

        // Lima diagnosis terbaru
        $latestDiagnoses = Diagnosis::with('user')
            ->latest()
            ->take(5)
            ->get();

        // Lima artikel terbaru
        $latestArticles = Article::latest()
            ->take(5)
            ->get();

        // Lima pengguna terbaru
        $latestUsers = User::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalDiagnoses',
            'totalArticles',
            'totalAdmins',
            'totalFarmers',
            'diagnosesByPlant',
            'completedDiagnoses',
            'pendingDiagnoses',
            'failedDiagnoses',
            'latestDiagnoses',
            'latestArticles',
            'latestUsers'
        ));
    }
}
