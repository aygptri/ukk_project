<?php

use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\DataPeminjamanController;
use App\Http\Controllers\DataPengembalianController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PantauanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard',[DataPeminjamanController::class, 'dashboard'])->name('dashboard');
Route::get('/dashboard/peminjaman', [DataPeminjamanController::class, 'dashboard_peminjaman'])->name('dashboard.peminjaman');
Route::get('/dashboard/alat-by-kategori/{kategoriId}',[DataPeminjamanController::class, 'getAlatByKategori'])->name('dashboard.getAlatByKategori');
Route::post('/dashboard/peminjaman', [DataPeminjamanController::class, 'store'])->name('dashboard.peminjaman.store');
Route::get('/dashboard/pengembalian', [DataPengembalianController::class, 'dashboard'])->name('dashboard.pengembalian');
Route::post('/dashboard/pengembalian',  [DataPengembalianController::class, 'store'])->name('dashboard.pengembalian.store');

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/pantauan', [PantauanController::class, 'index'])->name('petugas.pantauan');
    Route::put('/petugas/pantauan/{id}', [PantauanController::class, 'update'])->name('petugas.pantauan.update');
    Route::get('/petugas/pantauan/cetak',[PantauanController::class,'cetak'])->name('petugas.pantauan.cetak');
});

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/edit/edituser/{user}', [UserController::class, 'edit'])->name('admin.user.edit');
    Route::put('/admin/edit/edituser/{user}', [UserController::class, 'update'])->name('admin.user.update');
    Route::get('admin/manajamenuser', [UserController::class, 'index'])->name('admin.manajamenuser');
    Route::get('admin/user', [UserController::class, 'create'])->name('admin.user.create');
    Route::post('admin/user', [UserController::class, 'store'])->name('admin.user.store');
    Route::delete('/admin/manajamenuser/{user}', [UserController::class, 'destroy'])->name('admin.manajamen.destroy');
    
    Route::get('admin/kategori/create', [KategoriController::class, 'create'])->name('admin.kategori.create');
    Route::get('admin/kategori', [KategoriController::class, 'index'])->name('admin.kategori');
    Route::post('admin/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
    Route::get('admin/edit/editkategori/{id}', [KategoriController::class, 'edit'])->name('admin.kategori.edit');
    Route::put('admin/edit/editkategori/{id}', [KategoriController::class, 'update'])->name('admin.kategori.update');
    Route::delete('admin/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');
    
    Route::get('admin/alat', [AlatController::class, 'index'])->name('admin.alat');
    Route::get('admin/alat/tambah', [AlatController::class, 'create'])->name('admin.alat.create');
    Route::post('admin/alat', [AlatController::class, 'store'])->name('admin.alat.store');
    Route::get('admin/edit/editalat/{id}', [AlatController::class, 'edit'])->name('admin.edit.editalat');
    Route::put('admin/edit/editalat/{id}', [AlatController::class, 'update'])->name('admin.alat.update');
    Route::delete('admin/alat/{id}', [AlatController::class, 'destroy'])->name('admin.alat.destroy');
    
    Route::get('/admin/peminjaman', [DataPeminjamanController::class, 'index'])->name('admin.peminjaman');
    Route::get('/admin/peminjaman/create', [DataPeminjamanController::class, 'createAdmin'])->name('admin.peminjaman.create');
    Route::post('/admin/peminjaman', [DataPeminjamanController::class, 'storeAdmin'])->name('admin.peminjaman.store');
    Route::delete('/admin/peminjaman/{id}', [DataPeminjamanController::class, 'destroy'])->name('admin.peminjaman.destroy');
    
    Route::get('/admin/pengembalian',[DataPengembalianController::class, 'index'])->name('admin.pengembalian');
    Route::delete('/admin/pengembalian/{id}', [DataPengembalianController::class, 'destroy'])->name('admin.pengembalian.destroy');
    
    Route::get('/admin/aktivitas', [AktivitasController::class, 'index'])->name('admin.aktifitas');
});

require __DIR__.'/auth.php';