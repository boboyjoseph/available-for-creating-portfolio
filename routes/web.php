<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioAssetController;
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

Route::get('/admin/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout.compat');

Route::get('/super-admin/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('super-admin.logout.compat');

Route::get('/portfolio/{username}', [PortfolioController::class, 'show'])
    ->where('username', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('portfolio.show');

Route::get('/portfolio-assets/{path}', [PortfolioAssetController::class, 'show'])
    ->where('path', '.*')
    ->name('portfolio.asset');

Route::post('/portfolio/{username}/messages', [MessageController::class, 'store'])
    ->where('username', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('portfolio.messages.store');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    return view('dashboard', [
        'projectCount' => $user->projects()->count(),
        'skillCount' => $user->skills()->count(),
        'experienceCount' => $user->experiences()->count(),
        'messageCount' => $user->messages()->count(),
        'unreadMessageCount' => $user->messages()->where('is_read', false)->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard/portfolio', [UserPortfolioController::class, 'index'])->name('portfolio.manage');
    Route::post('/dashboard/portfolio/profile', [UserPortfolioController::class, 'updateProfile'])->name('portfolio.profile.update');
    Route::post('/dashboard/portfolio/projects', [UserPortfolioController::class, 'storeProject'])->name('portfolio.projects.store');
    Route::put('/dashboard/portfolio/projects/{project}', [UserPortfolioController::class, 'updateProject'])->name('portfolio.projects.update');
    Route::delete('/dashboard/portfolio/projects/{project}', [UserPortfolioController::class, 'deleteProject'])->name('portfolio.projects.destroy');
    Route::post('/dashboard/portfolio/skills', [UserPortfolioController::class, 'storeSkill'])->name('portfolio.skills.store');
    Route::put('/dashboard/portfolio/skills/{skill}', [UserPortfolioController::class, 'updateSkill'])->name('portfolio.skills.update');
    Route::delete('/dashboard/portfolio/skills/{skill}', [UserPortfolioController::class, 'deleteSkill'])->name('portfolio.skills.destroy');
    Route::post('/dashboard/portfolio/experiences', [UserPortfolioController::class, 'storeExperience'])->name('portfolio.experiences.store');
    Route::put('/dashboard/portfolio/experiences/{experience}', [UserPortfolioController::class, 'updateExperience'])->name('portfolio.experiences.update');
    Route::delete('/dashboard/portfolio/experiences/{experience}', [UserPortfolioController::class, 'deleteExperience'])->name('portfolio.experiences.destroy');

    Route::get('/dashboard/messages', [MessageController::class, 'inbox'])->name('messages.index');
    Route::patch('/dashboard/messages/{message}/read', [MessageController::class, 'read'])->name('messages.read');
    Route::patch('/dashboard/messages/{message}/unread', [MessageController::class, 'unread'])->name('messages.unread');
    Route::delete('/dashboard/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
