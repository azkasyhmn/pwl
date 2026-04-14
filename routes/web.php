<?php

use Illuminate\Support\Facades\Route;
// use App/Http/Controllers/HalloController;

Route::get('/', function () {
    return redirect('/beranda');
});
Route::get('/beranda', function () {
    return view('pages.beranda');
});
Route::get('/profile', function () {
    return view('pages.profile');
});
Route::get('/kontak', function () {
    return view('pages.kontak');
});

Route::get('/produk', function () {
    return view('pages.produk');
});


