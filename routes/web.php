<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout.desa');
});

Route::get('/login', [LoginController::class, 'index'])->name('backend.login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('backend.logout');

#routes landing page desa
Route::get('/', [DashboardController::class, 'index'])->name('layout.desa');
Route::get('/visimisi', [DashboardController::class, 'visimisi'])->name('layout.visimisi');
Route::get('/berita1', [DashboardController::class, 'berita1'])->name('layout.DetailBerita1');
#end routes landing page desa

#routes admin desa
Route::get('/dashboardAdmin', [DashboardController::class, 'indexDesa'])->name('backend.dashboard');

Route::get('/beritaAdmin', [DashboardController::class, 'indexBerita'])->name('backend.admin.beritaDesa.index');
Route::get('/tambahBerita', [DashboardController::class, 'tambahBerita'])->name('backend.admin.beritaDesa.tambah');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'indexDesa'])->name('backend.dashboard');
});
#routes admin desa