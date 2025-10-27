<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MitigasiController;
use Illuminate\Support\Facades\Route;

// Route::get('/form', [MahasiswaController::class, 'form']);
// Route::post('/simpan', [MahasiswaController::class, 'simpan']);
// Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);

Route::get('/formulir', [MitigasiController::class, 'formulir']);
Route::post('/save', [MitigasiController::class, 'save']);
Route::get('/daftar-Mitigasi', [MitigasiController::class, 'daftar']);
