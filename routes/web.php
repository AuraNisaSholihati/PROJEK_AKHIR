<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AntrianController;

// LOGIN
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');

// DASHBOARD
Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// USER
Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/tambah', [UserController::class, 'create'])->name('user.create');
Route::post('/user/simpan', [UserController::class, 'store'])->name('user.store');
Route::delete('/user/hapus/{id}', [UserController::class, 'destroy'])->name('user.destroy');

// WARGA
Route::get('/warga', [WargaController::class, 'index'])->name('warga.index');
Route::get('/warga/tambah', [WargaController::class, 'create'])->name('warga.create');
Route::post('/warga/simpan', [WargaController::class, 'store'])->name('warga.store');
Route::get('/warga/edit/{id}', [WargaController::class, 'edit'])->name('warga.edit');
Route::put('/warga/update/{id}', [WargaController::class, 'update'])->name('warga.update');
Route::delete('/warga/hapus/{id}', [WargaController::class, 'destroy'])->name('warga.destroy');
Route::post('/warga/hapus-terpilih', [WargaController::class, 'destroySelected'])->name('warga.destroySelected');
Route::delete('/warga/hapus-semua', [WargaController::class, 'destroyAll'])->name('warga.destroyAll');

// ANTRIAN
Route::get('/antrian/panggil/{id}', [AntrianController::class, 'panggil'])->name('antrian.panggil');
Route::post('/antrian/hapus-terpilih', [AntrianController::class, 'destroySelected'])->name('antrian.destroySelected');
Route::delete('/antrian/hapus-semua', [AntrianController::class, 'destroyAll'])->name('antrian.destroyAll');

Route::resource('/antrian', AntrianController::class)->except(['show']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');