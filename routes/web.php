<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserPortfolioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view()->exists('landing-premium')
        ? view('landing-premium')
        : view('landing');
});

Route::get('/portfolio/{username}', [PortfolioController::class, 'show'])
    ->where('username', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('portfolio.show');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    return view('dashboard', [
        'projectCount' => $user->projects()->count(),
        'skillCount' => $user->skills()->count(),
        'experienceCount' => $user->experiences()->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard/portfolio', [UserPortfolioController::class, 'index'])->name('portfolio.manage');
    Route::post('/dashboard/portfolio/profile', [UserPortfolioController::class, 'updateProfile'])->name('portfolio.profile.update');
    Route::post('/dashboard/portfolio/projects', [UserPortfolioController::class, 'storeProject'])->name('portfolio.projects.store');
    Route::delete('/dashboard/portfolio/projects/{project}', [UserPortfolioController::class, 'deleteProject'])->name('portfolio.projects.destroy');
    Route::post('/dashboard/portfolio/skills', [UserPortfolioController::class, 'storeSkill'])->name('portfolio.skills.store');
    Route::delete('/dashboard/portfolio/skills/{skill}', [UserPortfolioController::class, 'deleteSkill'])->name('portfolio.skills.destroy');
    Route::post('/dashboard/portfolio/experiences', [UserPortfolioController::class, 'storeExperience'])->name('portfolio.experiences.store');
    Route::delete('/dashboard/portfolio/experiences/{experience}', [UserPortfolioController::class, 'deleteExperience'])->name('portfolio.experiences.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
