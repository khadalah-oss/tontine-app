<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TontineController;
use App\Http\Controllers\TourController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('membres', MembreController::class);
    Route::resource('tontines', TontineController::class);
    Route::get('/cotisations/pdf', [CotisationController::class, 'exportPdf'])->name('cotisations.pdf');
    Route::resource('cotisations', CotisationController::class);
    Route::resource('tours', TourController::class);
    Route::patch('tours/{tour}/passe', [TourController::class, 'marquerPasse'])->name('tours.passe');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.index');
        Route::put('/admin/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.updateRole');
        Route::delete('/admin/users/{user}', [AdminController::class, 'destroy'])->name('admin.destroy');
    });
});

require __DIR__.'/auth.php';
