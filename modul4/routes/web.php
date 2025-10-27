<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\DataController;
use App\Http\controllers\ArtikelController;
use App\Http\controllers\StudentController;
use App\Http\controllers\BeritaController;

Route::get('/form', [DataController::class, 'form']);
Route::post('/proses', [DataController::class, 'proses']);


Route::get('/formdata', [ArtikelController::class, 'formdata']);
Route::post('/output', [ArtikelController::class, 'output']);

Route::get('/student', [StudentController::class, 'index'])->name('students.index');

Route::get('/tubes', [BeritaController::class, 'index']);
Route::post('/tubes', [BeritaController::class, 'store'])->name('berita.store');