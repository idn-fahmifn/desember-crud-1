<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{ItemController, LocationController, ProfileController};

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // routing location
    // index
    Route::get('/locations', [LocationController::class, 'index'])->name('location.index');
    Route::post('/locations', [LocationController::class, 'store'])->name('location.store');
    Route::get('/locations/{param}', [LocationController::class, 'show'])->name('location.show');
    Route::put('/locations/{param}', [LocationController::class, 'update'])->name('location.update');
    Route::delete('/locations/{param}', [LocationController::class, 'destroy'])->name('location.destroy');

    // routing untuk items
    Route::resource('/items', ItemController::class);

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
