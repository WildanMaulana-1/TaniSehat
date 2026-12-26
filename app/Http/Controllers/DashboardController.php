<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Diagnosis;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Ambil artikel edukasi terbaru yang sudah diterbitkan.
        $latestArticles = Article::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        // Ambil diagnosis milik petani yang sedang login.
        $diagnosisQuery = Diagnosis::where('user_id', $user->id);

        $totalDiagnoses = (clone $diagnosisQuery)->count();

        $totalPlants = (clone $diagnosisQuery)
            ->distinct('plant')
            ->count('plant');

        $latestDiagnosis = (clone $diagnosisQuery)
            ->latest()
            ->first();

        $recentDiagnoses = (clone $diagnosisQuery)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'latestArticles',
            'totalDiagnoses',
            'totalPlants',
            'latestDiagnosis',
            'recentDiagnoses'
        ));
    }
}
