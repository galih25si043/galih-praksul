<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

// Pertemuan 11: Authentication, Session, Middleware & Role
Route::get('/pertemuan-11', [AuthController::class, 'showLogin'])->name('login');
Route::post('/pertemuan-11/login', [AuthController::class, 'login']);
Route::post('/pertemuan-11/logout', [AuthController::class, 'logout']);

// Route yang dilindungi Middleware auth & role
Route::get('/pertemuan-11/halaman-admin', function () {
    return back()->with('success', 'Berhasil masuk ke Halaman Khusus ADMIN! Middleware role:admin mengizinkan akses Anda.');
})->middleware(['auth', 'role:admin']);

Route::get('/pertemuan-11/halaman-user', function () {
    return back()->with('success', 'Berhasil masuk ke Halaman Khusus USER! Middleware role:user mengizinkan akses Anda.');
})->middleware(['auth', 'role:user']);
