<?php

use Illuminate\Support\Facades\Route;

// Halaman A (grid warna)
Route::view('/uts/versi-a', 'uts.versi_a')->name('uts.a');

// Halaman B (DOM: tambah/kurangi bunga + ganti warna teks/bg)
Route::view('/uts/versi-b', 'uts.versi_b')->name('uts.b');

// Arahkan root ke Versi A
Route::redirect('/', '/uts/versi-a');
