<?php

use App\Http\Controllers\LessonPlanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    return Inertia::render('Dashboard', [
        'totalPlanos' => $user->lessonPlans()->count(),
        'ultimosPlanos' => $user->lessonPlans()
            ->withCount('bnccSkills')
            ->latest()
            ->take(3)
            ->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('planos', LessonPlanController::class)
        ->only(['index', 'create', 'store', 'show'])
        ->parameters(['planos' => 'plano']);
    Route::post('planos/sugerir', [LessonPlanController::class, 'sugerir'])
        ->name('planos.sugerir');
    Route::get('planos/{plano}/pdf', [LessonPlanController::class, 'pdf'])
        ->name('planos.pdf');
});

require __DIR__.'/auth.php';
