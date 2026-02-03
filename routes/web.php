<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MilitaryPersonnelController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PsychologicalTestController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Авторизованные маршруты
Route::middleware(['auth', 'verified'])->group(function () {
    // Панель управления
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/chart-data', [DashboardController::class, 'getChartData'])->name('api.chart-data');

    // Профиль пользователя
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Военнослужащие
    Route::resource('personnel', MilitaryPersonnelController::class);

    // Психологические тесты
    Route::resource('psychological-tests', PsychologicalTestController::class);
    Route::post('/psychological-tests/{test}/questions', [PsychologicalTestController::class, 'addQuestion'])->name('psychological-tests.add-question');
    Route::delete('/psychological-tests/{test}/questions/{question}', [PsychologicalTestController::class, 'removeQuestion'])->name('psychological-tests.remove-question');

    // Оценки
    Route::resource('assessments', AssessmentController::class)->except(['edit', 'update']);
    Route::get('/assessments/{assessment}/conduct', [AssessmentController::class, 'conduct'])->name('assessments.conduct');
    Route::post('/assessments/{assessment}/submit', [AssessmentController::class, 'submitAnswers'])->name('assessments.submit');
    Route::post('/assessments/{assessment}/cancel', [AssessmentController::class, 'cancel'])->name('assessments.cancel');
    Route::get('/assessments/{assessment}/report', [AssessmentController::class, 'exportReport'])->name('assessments.report');

    // Управление пользователями (только для админов)
    Route::middleware(['admin'])->group(function () {
        Route::resource('users', UserController::class);
    });

    // Статистика
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics.index');
    Route::get('/statistics/chart-data', [StatisticsController::class, 'getChartData'])->name('statistics.chart-data');
    Route::get('/statistics/export', [StatisticsController::class, 'export'])->name('statistics.export');

    // Анализ лица (Face ID для определения эмоций)
    Route::get('/face-analysis', [App\Http\Controllers\FaceAnalysisController::class, 'index'])->name('face-analysis.index');
    Route::post('/face-analysis/analyze', [App\Http\Controllers\FaceAnalysisController::class, 'analyze'])->name('face-analysis.analyze');
});

require __DIR__ . '/auth.php';
