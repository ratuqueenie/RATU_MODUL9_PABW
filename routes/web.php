<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route ini wajib ada agar middleware 'auth' tidak error saat user belum login
Route::get('/login', function () {
    return response()->json([
        'message' => 'Unauthorized. Please login first.'
    ], 401);
})->name('login');