<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Route untuk guest (belum login) - langsung ke halaman login
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Route untuk authenticated users (sudah login)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/deskripsi-umum', [HomeController::class, 'deskripsiUmum'])->name('deskripsi.umum');
    Route::get('/arsip/{category}', [HomeController::class, 'arsipDigital'])->name('arsip.digital');
    Route::get('/artifact/{id}', [HomeController::class, 'showDetail'])->name('artifact.detail');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // LOGOUT UNTUK USER BIASA
});

// Admin routes (hanya admin yang bisa akses)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/create', [AdminController::class, 'createArtifact'])->name('create');
    Route::post('/store', [AdminController::class, 'storeArtifact'])->name('store');
    Route::get('/edit/{id}', [AdminController::class, 'editArtifact'])->name('edit');
    Route::put('/update/{id}', [AdminController::class, 'updateArtifact'])->name('update');
    Route::delete('/delete/{id}', [AdminController::class, 'deleteArtifact'])->name('delete');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout'); // LOGOUT KHUSUS ADMIN
});