<?php

use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

// Protected routes (frontend protection via JS, API has its own auth)
Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/alat', function () {
    return view('alat');
});

Route::get('/sewa', function () {
    return view('sewa');
});

Route::get('/riwayat', function () {
    return view('riwayat');
});
