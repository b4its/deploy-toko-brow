<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EbookController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ─── Halaman Utama ────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/gallery', function () {
    return view('gallery');
})->name('gallery');

// ─── Autentikasi (Guest Only) ─────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// ─── Logout & Profile (Auth Only) ────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Edit profil — semua user yang login (admin & visitor)
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ─── E-Book ───────────────────────────────────────────────────────────────────
Route::get('/e-book', [EbookController::class, 'index'])->name('ebook.index');
Route::get('/e-book/{token}/baca', [EbookController::class, 'read'])->name('ebook.read');
Route::get('/e-book/{token}/stream', [EbookController::class, 'stream'])->name('ebook.stream');

// ─── Admin — Download QR Code ─────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/ebooks/{ebook}/qr-download', [EbookController::class, 'downloadQr'])
        ->name('admin.ebook.qr.download');
});
