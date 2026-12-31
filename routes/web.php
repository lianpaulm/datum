<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::inertia('/settings/profile', 'settings/Account')->name('profile.edit');
    Route::patch('/settings/profile', [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::put('/settings/password', [AccountController::class, 'updatePassword'])
        ->middleware('throttle:6,1')->name('user-password.update');

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::patch('/projects/{project}/archive', [ProjectController::class, 'archive'])->name('projects.archive');
    Route::patch('/projects/{project}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
    Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::prefix('/projects/{project}')->name('projects.')->scopeBindings()->group(function () {
        Route::put('/brief', [DiscoveryController::class, 'updateBrief'])->name('brief.update');
        Route::post('/requirements', [DiscoveryController::class, 'storeRequirement'])->name('requirements.store');
        Route::patch('/requirements/{requirement}', [DiscoveryController::class, 'updateRequirement'])->name('requirements.update');
        Route::delete('/requirements/{requirement}', [DiscoveryController::class, 'destroyRequirement'])->name('requirements.destroy');
        Route::post('/stages/1/complete', [DiscoveryController::class, 'complete'])->name('discovery.complete');
    });
    Route::redirect('/dashboard', '/projects')->name('dashboard');
});
