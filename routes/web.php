<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

// Pertemuan 11: Authentication, Session, Middleware & Role
Route::get('/pertemuan-11', [AuthController::class, 'showLogin'])->name('login');
Route::post('/pertemuan-11/login', [AuthController::class, 'login']);
Route::post('/pertemuan-11/logout', [AuthController::class, 'logout']);

// Halaman khusus Admin (dilindungi middleware auth & role:admin)
Route::get('/data-user', [AuthController::class, 'dataUser'])->middleware(['auth', 'role:admin']);

// Pertemuan 13: Upload Files (Single & Multiple)
Route::get('/pertemuan-13', [UploadController::class, 'index']);
Route::post('/pertemuan-13/avatar', [UploadController::class, 'updateAvatar']);
Route::post('/pertemuan-13/products', [UploadController::class, 'storeProduct']);
Route::delete('/pertemuan-13/products/{product}', [UploadController::class, 'destroyProduct']);