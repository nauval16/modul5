<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\TamuController;

Route::get('/form', [MahasiswaController::class, 'form']);
Route::post('/simpan', [MahasiswaController::class, 'simpan']);
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);

// TA (Membuat Versi Tamu)
Route::get('/form-tamu', [TamuController::class, 'form']);
Route::post('/simpan-tamu', [TamuController::class, 'simpan']);
Route::get('/daftar-tamu', [TamuController::class, 'daftar']);