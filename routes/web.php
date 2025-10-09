<?php

use App\Http\Controllers\EntryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('entries.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('entries', EntryController::class);
    Route::get('/favorites', [EntryController::class, 'favorites'])->name('entries.favorites');
    Route::post('/entries/{entry}/favorite', [EntryController::class, 'toggleFavorite'])->name('entries.favorite');
    Route::get('/stats', [EntryController::class, 'stats'])->name('entries.stats');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
