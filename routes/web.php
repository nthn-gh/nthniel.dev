<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Public pages — anyone can open these
Route::get('/', [PortfolioController::class, 'index'])->name('home');

Route::post('contact', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Signed-in users
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Portfolio owner only (see the "manage-portfolio" gate in AppServiceProvider).
// Anyone else who is logged in gets 403 Forbidden.
Route::middleware(['auth', 'can:manage-portfolio'])->group(function () {
    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::put('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    Route::get('inbox', [MessageController::class, 'index'])->name('inbox.index');
    Route::patch('inbox/{message}/read', [MessageController::class, 'markAsRead'])->name('inbox.read');
});

require __DIR__.'/settings.php';
