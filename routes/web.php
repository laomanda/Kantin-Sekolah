<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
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

// Landing page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Auth pages (frontend views)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/siswa/dashboard', function () {
        return view('siswa.dashboard');
    })->name('siswa.dashboard');

Route::get('/kantin/dashboard', function() {
    return view('kantin.dashboard');
})->name('kantin.dashboard');

Route::get('/bank/dashboard', function() {
    return view('bank.dashboard');
})->name('bank.dashboard');

Route::get('/admin/dashboard', function() {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/siswa/jajanan', function () {
        return view('siswa.jajanan');
    })->name('siswa.jajanan');

Route::middleware(['auth:sanctum', 'checkrole:kantin'])->prefix('kantin')->group(function () {
    // ... route dashboard kantin Anda ...

    // TAMBAHKAN DUA ROUTE INI
    Route::get('/cetak/semua-transaksi', function () {
        return view('kantin.cetak-semua-transaksi');
    })->name('kantin.cetak.semua');

    Route::get('/cetak/transaksi-detail', function () {
        return view('kantin.cetak-detail-transaksi');
    })->name('kantin.cetak.detail');
});
