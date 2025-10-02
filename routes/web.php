<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('kelompok2.home');
});

Route::get('/fawaz', function () {
    return view('kelompok2.fawaz');
});

Route::get('/bian', function () {
    return view('kelompok2.bian');
});

Route::get('/sheira', function () {
    return view('kelompok2.sheira');
});

Route::get('/raya', function () {
    return view('kelompok2.raya');
});

Route::get('/putra', function () {
    return view('kelompok2.putra');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/users', [UserController::class, 'index'])->name('users.index');

require __DIR__ . '/auth.php';
