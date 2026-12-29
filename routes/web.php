<?php

use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Http\Middleware\EnsurePortfolioOwner;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])
    ->name('home');

Route::middleware([
    'auth',
    EnsurePortfolioOwner::class,
    'verified'
])->group(function () {

    Route::inertia('dashboard', 'Dashboard')
        ->name('dashboard');

    Route::get('/manage-projects', [ProjectController::class, 'index'])
        ->name('projects.index');

    Route::post('/manage-projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::put('/manage-projects/{project}', [ProjectController::class, 'update'])
        ->name('projects.update');

    Route::delete('/manage-projects/{project}', [ProjectController::class, 'destroy'])
        ->name('projects.destroy');
});

require __DIR__.'/settings.php';