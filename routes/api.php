<?php

use App\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Semua route di sini memiliki prefix /api.
|
*/

// [Route Utama] Endpoint untuk index dan validasi (Tugas 4)
// Contoh URL: GET /api/books?paginate=2
Route::get('books', [BookController::class, 'index']);

// Route pencarian dan filter yang sudah ada sebelumnya
Route::get('books/search', [BookController::class, 'search']);
Route::get('books/filter/year', [BookController::class, 'filterByYear']);
Route::get('books/filter', [BookController::class, 'filterByPublisherAndAuthor']);

// -----------------------------------------------------------------------------------
// PENAMBAHAN UNTUK TUGAS AKHIR
// -----------------------------------------------------------------------------------

// [Tugas 1] Endpoint Filter Berdasarkan Rentang Tahun
// Menghubungkan ke method filterByRange()
// Contoh URL: GET /api/books/range?start=1998&end=2000
Route::get('books/range', [BookController::class, 'filterByRange']);

// [Tugas 2] Endpoint Sorting Berdasarkan Tahun
// Menghubungkan ke method sortByYear()
// Contoh URL: GET /api/books/sort/year?order=desc
Route::get('books/sort/year', [BookController::class, 'sortByYear']);