<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RH\DepartementController;
use App\Http\Controllers\RH\FreelanceController;
use App\Http\Controllers\RH\EmployeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes pour les départements
    Route::resource('departements', DepartementController::class);

    // Routes pour les freelances
    Route::resource('freelances', FreelanceController::class);

    // Routes pour les employés
    Route::resource('employes', EmployeController::class);
});

require __DIR__.'/auth.php';
