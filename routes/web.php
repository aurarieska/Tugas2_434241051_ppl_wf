<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// (a) Routing paling sederhana: mengembalikan teks langsung
Route::get('/halo', function () {
    return 'Halo, ini respons langsung dari closure.';
});

// (b) Routing dengan parameter dinamis
Route::get('/halo/{nama}', function (string $nama) {
    return "Halo, {$nama}!";
});

// (c) Routing dengan parameter opsional dan nilai bawaan
Route::get('/produk/{kategori?}', function (?string $kategori = 'semua') {
    return "Menampilkan produk kategori: {$kategori}";
});

use App\Http\Controllers\ProdukController;

Route::get('/katalog', [ProdukController::class, 'index'])
    ->name('katalog.index');


Route::get('/katalog/kategori/{nama}', [ProdukController::class, 'byKategori'])
    ->name('katalog.kategori');

Route::get('/katalog/{id}', [ProdukController::class, 'show'])
    ->name('katalog.show')
    ->whereNumber('id');
