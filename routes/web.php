<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard (Admin & User)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {

    if (auth()->user()->role === 'admin') {
        return view('admin.dashboard');
    }

    return view('user.dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    // Kategori Komik
    Route::resource('categories', CategoryController::class);

    // Komik
    Route::resource('comic', ComicController::class);

    // Peminjaman (ADMIN)
    Route::resource('loan', LoanController::class)
        ->only(['index', 'update']);
});

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('user')->group(function () {

    // User lihat daftar komik
    Route::get('/comic', [ComicController::class, 'userIndex'])
        ->name('user.comic.index');

    // User pinjam komik
    Route::post('/loan/{comic}', [LoanController::class, 'store'])
        ->name('user.loan.store');

    // Riwayat peminjaman user
    Route::get('/loan', [LoanController::class, 'userIndex'])
        ->name('user.loan.index');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
