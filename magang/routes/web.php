<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MahasiswaController as AdminMahasiswaController;
use App\Http\Controllers\Admin\DosenController as AdminDosenController;
use App\Http\Controllers\Admin\TempatPklController as AdminTempatPklController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\LogbookController as AdminLogbookController;
use App\Http\Controllers\Admin\BimbinganController as AdminBimbinganController;
use App\Http\Controllers\Admin\NilaiController as AdminNilaiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') return redirect()->route('admin.dashboard');
    if ($role === 'mahasiswa') return redirect()->route('mahasiswa.dashboard');
    if ($role === 'dosen') return redirect()->route('dosen.dashboard');
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('mahasiswa', AdminMahasiswaController::class)->except(['show']);
    Route::resource('dosen', AdminDosenController::class)->except(['show']);
    Route::resource('tempat-pkl', AdminTempatPklController::class)->except(['show']);
    Route::resource('pengajuan', AdminPengajuanController::class)->only(['index', 'edit', 'update']);
    Route::resource('logbook', AdminLogbookController::class)->only(['index']);
    Route::resource('bimbingan', AdminBimbinganController::class)->only(['index']);
    Route::resource('nilai', AdminNilaiController::class)->only(['index']);
});

// Rute Mahasiswa
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Http\Controllers\Mahasiswa\PengajuanPklController as MahasiswaPengajuan;
use App\Http\Controllers\Mahasiswa\DokumenPklController as MahasiswaDokumen;
use App\Http\Controllers\Mahasiswa\LogbookController as MahasiswaLogbook;
use App\Http\Controllers\Mahasiswa\BimbinganController as MahasiswaBimbingan;
use App\Http\Controllers\Mahasiswa\NilaiController as MahasiswaNilai;
use App\Http\Controllers\Mahasiswa\LaporanController as MahasiswaLaporan;

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaDashboard::class, 'index'])->name('dashboard');
    Route::resource('pengajuan', MahasiswaPengajuan::class)->only(['index', 'create', 'store']);
    Route::get('dokumen', [MahasiswaDokumen::class, 'index'])->name('dokumen.index');
    Route::put('dokumen', [MahasiswaDokumen::class, 'update'])->name('dokumen.update');
    Route::resource('logbook', MahasiswaLogbook::class)->only(['index', 'create', 'store']);
    Route::resource('bimbingan', MahasiswaBimbingan::class)->only(['index', 'create', 'store']);
    Route::resource('laporan', MahasiswaLaporan::class)->only(['index', 'create', 'store']);
    Route::get('laporan/{laporan}/reupload', [MahasiswaLaporan::class, 'reupload'])->name('laporan.reupload');
    Route::put('laporan/{laporan}/reupload', [MahasiswaLaporan::class, 'updateFile'])->name('laporan.updateFile');
    Route::get('nilai', [MahasiswaNilai::class, 'index'])->name('nilai.index');
});

// Rute Dosen
use App\Http\Controllers\Dosen\DashboardController as DosenDashboard;
use App\Http\Controllers\Dosen\MahasiswaController as DosenMahasiswa;
use App\Http\Controllers\Dosen\BimbinganController as DosenBimbingan;
use App\Http\Controllers\Dosen\LogbookController as DosenLogbook;
use App\Http\Controllers\Dosen\NilaiController as DosenNilai;
use App\Http\Controllers\Dosen\LaporanController as DosenLaporan;

Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DosenDashboard::class, 'index'])->name('dashboard');
    
    Route::get('/mahasiswa', [DosenMahasiswa::class, 'index'])->name('mahasiswa.index');
    
    Route::get('/bimbingan', [DosenBimbingan::class, 'index'])->name('bimbingan.index');
    Route::put('/bimbingan/{bimbingan}', [DosenBimbingan::class, 'update'])->name('bimbingan.update');
    Route::get('/riwayat-bimbingan', [DosenBimbingan::class, 'riwayat'])->name('riwayat-bimbingan.index');
    
    Route::get('/logbook', [DosenLogbook::class, 'index'])->name('logbook.index');
    Route::put('/logbook/{logbook}', [DosenLogbook::class, 'update'])->name('logbook.update');
    
    Route::get('/nilai', [DosenNilai::class, 'index'])->name('nilai.index');
    Route::get('/nilai/create/{mahasiswa}', [DosenNilai::class, 'create'])->name('nilai.create');
    Route::post('/nilai', [DosenNilai::class, 'store'])->name('nilai.store');

    Route::get('/laporan', [DosenLaporan::class, 'index'])->name('laporan.index');
    Route::put('/laporan/{laporan}', [DosenLaporan::class, 'update'])->name('laporan.update');
});

// ─── Profile Routes ───────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

