<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtikelController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini adalah tempat untuk mendaftarkan semua rute aplikasi kamu.
|
*/

// 1. Halaman Utama (Menampilkan Semua Berita)
Route::get('/', [ArtikelController::class, 'index']);

// 2. Halaman Detail Satu Berita (Berdasarkan Slug)
Route::get('/artikel/{slug}', [ArtikelController::class, 'show']);

// 3. Halaman Form Tambah Artikel Baru
Route::get('/admin/artikel/create', [ArtikelController::class, 'create']);

// 4. Proses Simpan Artikel Baru ke Database
Route::post('/admin/artikel', [ArtikelController::class, 'store']);

// 5. Halaman Form Edit Artikel
Route::get('/admin/artikel/{id}/edit', [ArtikelController::class, 'edit']);

// 6. FIX: Proses Update Data dialihkan ke POST agar anti-macet dan lancar seperti form tambah
Route::post('/admin/artikel/{id}/update', [ArtikelController::class, 'update']);

// 7. Proses Hapus Artikel
Route::delete('/admin/artikel/{id}', [ArtikelController::class, 'destroy']);

// 8. Proses Ambil Berita Otomatis (News Aggregator)
Route::get('/admin/fetch-aggregator', [ArtikelController::class, 'fetchAggregator']);