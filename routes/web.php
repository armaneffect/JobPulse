<?php

use App\Http\Controllers\CompanieController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('subview.home');
});

Route::get('/dashboard', function () {
    return view('subview.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/company/store', [CompanieController::class, 'storeCompany'])->name('company.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
