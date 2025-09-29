<?php

use App\Http\Controllers\CompanieController;
use App\Http\Controllers\JobPostController;
use App\Http\Controllers\ProfileController;
use App\Models\JobPost;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $jobPosts = JobPost::with('companie:id,name,logo','requireds')->latest()->limit(6)->get();
    //return response()->json(['jobPosts' => $jobPosts]);

    return view('subview.home', compact('jobPosts',));
});

Route::get('/dashboard', function () {
    return view('subview.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/company/store', [CompanieController::class, 'storeCompany'])->name('company.store');
Route::post('/job/create', [JobPostController::class, 'storeJob'])->middleware(['auth', 'company'])->name('job.create');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
