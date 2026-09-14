<?php

use Illuminate\Support\Facades\Route;

// 1. Halaman Frontend (Akses Utama)
Route::get('/', function () {
    return view('frontend');
});

// 2. Halaman Login
Route::get('/login', function () {
    return view('login');
});

// 3. Halaman Admin Dashboard
Route::get('/admin', function () {
    return view('admin');
});