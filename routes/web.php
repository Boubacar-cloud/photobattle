<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\Auth\UtilisateurInscriptionController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🔥 HOME redirect (Breeze safe)
Route::get('/dashboard', fn () => redirect('/'))->name('dashboard');

// 🔥 HOME
Route::get('/', [PhotoController::class, 'index'])
    ->middleware('auth')
    ->name('home');

Route::post('/register', [UtilisateurInscriptionController::class, 'enregistrer']);
Route::middleware('auth')->group(function () {

    // 📤 upload photo
    Route::post('/upload', [PhotoController::class, 'store'])->name('upload');

    // 🗳 vote
    Route::post('/vote', [VoteController::class, 'vote'])->name('vote');
    Route::post('/passer', [VoteController::class, 'passer'])->name('passer');

    // 📊 STATISTIQUES (AJOUT IMPORTANT)
    Route::get('/stats', [PhotoController::class, 'stats'])->name('stats');

    // 👤 profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🔐 Breeze auth
require __DIR__.'/auth.php';