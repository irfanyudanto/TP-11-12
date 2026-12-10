<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Halaman form mahasiswa
Route::get('/', [MahasiswaController::class, 'index']);

// Proses menyimpan data ke Session
Route::post('/simpan', [MahasiswaController::class, 'simpan']);

// Halaman hasil data mahasiswa
Route::get('/hasil', [MahasiswaController::class, 'hasil']);
