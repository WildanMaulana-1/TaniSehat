<?php

use App\Http\Controllers\Farmer\DiagnosisController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\DiagnosisReportController;
use App\Http\Controllers\Admin\ArticleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArticleController as FarmerArticleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PlantController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('landing');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('articles', ArticleController::class);

        Route::get('/reports/diagnoses', [DiagnosisReportController::class, 'index'])
            ->name('reports.diagnoses');

        Route::get('/users', [UserManagementController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/role', [UserManagementController::class, 'updateRole'])
            ->name('users.updateRole');

        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
            ->name('users.destroy');

            Route::resource('plants', PlantController::class)
            ->except(['show']);
    });

Route::middleware(['auth', 'role:petani'])
    ->prefix('petani')
    ->name('farmer.')
    ->group(function () {
        Route::get('/diagnosis', [DiagnosisController::class, 'create'])
            ->name('diagnoses.create');

        Route::post('/diagnosis', [DiagnosisController::class, 'store'])
            ->name('diagnoses.store');

        Route::get('/riwayat-diagnosis', [DiagnosisController::class, 'history'])
            ->name('diagnoses.history');
    });

Route::get('/articles', [FarmerArticleController::class, 'index'])
    ->name('articles.index');

Route::get('/articles/{article}', [FarmerArticleController::class, 'show'])
    ->name('articles.show');
require __DIR__.'/auth.php';
