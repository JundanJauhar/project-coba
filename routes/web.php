<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Contoh route untuk profile (uncomment jika sudah dibuat)
// Route::get('/profile', function () {
//     return view('profile');
// })->name('profile');

// Route untuk logout (uncomment jika menggunakan authentication)
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
