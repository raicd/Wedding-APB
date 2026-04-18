<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TemaController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\CustomController;

use App\Http\Controllers\Admin\PaketController as AdminPaketController;
use App\Http\Controllers\Admin\TemaController as AdminTemaController;
use App\Http\Controllers\Admin\LokasiController as AdminLokasiController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;


// ======================
// USER
// ======================

Route::get('/', fn()=>view('pages.home'))->name('home');
Route::get('/tentang', fn()=>view('pages.tentang'))->name('tentang');

Route::get('/paket', [PaketController::class,'index'])->name('paket.index');
Route::get('/paket/{id}', [PaketController::class,'show'])->name('paket.show');

Route::get('/tema', [TemaController::class,'index'])->name('tema.index');
Route::get('/tema/{id}', [TemaController::class,'show'])->name('tema.show');

Route::get('/lokasi', [LokasiController::class,'index'])->name('lokasi.index');
Route::get('/jadwal', [JadwalController::class,'index'])->name('jadwal.index');
Route::get('/custom', [CustomController::class,'index'])->name('custom.index');


// ======================
// ADMIN
// ======================

// login
Route::get('/admin/login', fn()=>view('admin.auth.login'))->name('admin.login');
Route::post('/admin/login', [AuthController::class,'login']);
Route::post('/admin/logout', [AuthController::class,'logout'])->name('admin.logout');
Route::post('/admin/login', [AuthController::class,'login'])->name('admin.login.post');

// dashboard
Route::get('/admin', [DashboardController::class,'index'])->name('admin.dashboard');
Route::get('/admin/api/dashboard', [DashboardController::class,'api']);

// paket
Route::get('/admin/paket', [AdminPaketController::class,'index'])->name('admin.paket.index');
Route::get('/admin/api/paket', [AdminPaketController::class,'api']);
Route::post('/admin/paket', [AdminPaketController::class,'store']);
Route::post('/admin/paket/{id}', [AdminPaketController::class,'update']);
Route::delete('/admin/paket/{id}', [AdminPaketController::class,'destroy']);

// tema
Route::get('/admin/tema', [AdminTemaController::class,'index'])->name('admin.tema.index');
Route::get('/admin/api/tema', [AdminTemaController::class,'api']);
Route::post('/admin/tema', [AdminTemaController::class,'store']);
Route::delete('/admin/tema/{id}', [AdminTemaController::class,'destroy']);

// lokasi
Route::get('/admin/lokasi', [AdminLokasiController::class,'index'])->name('admin.lokasi.index');
Route::get('/admin/api/lokasi', [AdminLokasiController::class,'api']);
Route::post('/admin/lokasi', [AdminLokasiController::class,'store']);
Route::delete('/admin/lokasi/{id}', [AdminLokasiController::class,'destroy']);

// layanan
Route::get('/admin/layanan', [AdminLayananController::class,'index'])->name('admin.layanan.index');
Route::get('/admin/api/layanan', [AdminLayananController::class,'api']);
Route::post('/admin/layanan', [AdminLayananController::class,'store']);
Route::delete('/admin/layanan/{id}', [AdminLayananController::class,'destroy']);

