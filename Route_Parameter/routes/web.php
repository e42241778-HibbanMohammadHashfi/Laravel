<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tiket', function () {
    $tiketList = [
        ['nama' => 'Pantai Pulau Merah', 'harga' => 10000],
        ['nama' => 'Green Island', 'harga' => 12000],
        ['nama' => 'Pantai Wedi Ireng', 'harga' => 7000],
        ['nama' => 'Pantai Boom', 'harga' => 7500],
    ];

    return view('tiket-list', compact('tiketList'));
});

// halaman detail tiket
Route::get('/tiket/{tempat}/{harga}', function ($tempat, $harga) {
    return view('tiket-detail', compact('tempat', 'harga'));
});