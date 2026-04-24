<?php

use App\Http\Controllers\BukuController;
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

Route::get('/buku', [BukuController::class, 'index'])->name('buku');

Route::get('/create', [BukuController::class, 'create'])->name('form-create');

Route::post('/store', [BukuController::class, 'store'])->name('store');


