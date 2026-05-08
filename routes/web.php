<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EkstrakurikulerController;

Route::get('/ekskul', [EkstrakurikulerController::class, 'index']);
Route::get('/ekskul/tambah', [EkstrakurikulerController::class, 'create']);
Route::post('/ekskul', [EkstrakurikulerController::class, 'store']);
Route::get('/ekskul/{id}/edit', [EkstrakurikulerController::class, 'edit']);
Route::put('/ekskul/{id}', [EkstrakurikulerController::class, 'update']);
Route::delete('/ekskul/{id}', [EkstrakurikulerController::class, 'destroy']);

// Halaman utama untuk menampilkan data
Route::get('/ekskul', [EkstrakurikulerController::class, 'index']);

// Halaman form tambah data
Route::get('/ekskul/tambah', [EkstrakurikulerController::class, 'create']);

// Proses menyimpan data ke database
Route::post('/ekskul/simpan', [EkstrakurikulerController::class, 'store']);

// Route untuk menampilkan halaman edit
Route::get('/ekskul/{id}/edit', [EkstrakurikulerController::class, 'edit']);

// Route untuk memproses update data
Route::put('/ekskul/{id}', [EkstrakurikulerController::class, 'update']);