<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceHistoryController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\AdminController;

Route::middleware(['auth'])->group(function () {
    Route::get('/historial', [ServiceHistoryController::class, 'index'])->name('historial.index');
    Route::get('/cotizaciones', [QuotationController::class, 'index'])->name('cotizaciones.index');
    Route::get('/cotizaciones/create', [QuotationController::class, 'create'])->name('cotizaciones.create');
    Route::post('/cotizaciones', [QuotationController::class, 'store'])->name('cotizaciones.store');
});

Route::middleware(['auth','admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
});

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
});

require __DIR__.'/auth.php';
