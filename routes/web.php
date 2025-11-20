<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Halaman utama pakai dashboard
    return view('pages.dashboard');
});

Route::get('/blank', function () {
    // Halaman blank page untuk tugas
    return view('pages.blank');
});
