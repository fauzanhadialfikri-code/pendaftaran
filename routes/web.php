<?php

use Illuminate\Support\Facades\Route;

// Dashboard
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Verifikator\DashboardController as VerifikatorDashboardController;

// Admin Controller
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\GelombangController;

// Controller Umum
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\CalonSiswaController;

use App\Http\Controllers\BerkasPendaftaranController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\Siswa\BiodataController;
use App\Http\Controllers\Siswa\PendaftaranController;
use App\Http\Controllers\Siswa\BerkasController;
Route::get('/', function () {
    return view('welcome');
});


// =============================
// DASHBOARD REDIRECT
// =============================
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

});


// =============================
// ADMIN
// =============================
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::resource('jurusan', JurusanController::class);

    Route::resource('tahun-ajaran', TahunAjaranController::class);

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])
        ->name('laporan.pdf');

    Route::get('/laporan/excel', [LaporanController::class, 'excel'])
        ->name('laporan.excel');

});
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('gelombang', GelombangController::class);

});


// =============================
// SISWA
// =============================
Route::middleware(['auth','role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function(){

        Route::get('/dashboard',[SiswaDashboardController::class,'index'])
            ->name('dashboard');

        Route::get('/biodata',[BiodataController::class,'index'])
            ->name('biodata.index');

        Route::post('/biodata',[BiodataController::class,'store'])
            ->name('biodata.store');

        Route::get('/pendaftaran',[PendaftaranController::class,'index'])
            ->name('pendaftaran.index');

        Route::post('/pendaftaran',[PendaftaranController::class,'store'])
            ->name('pendaftaran.store');
Route::get('/berkas', [\App\Http\Controllers\Siswa\BerkasController::class, 'index'])
    ->name('berkas.index');

Route::post('/berkas', [\App\Http\Controllers\Siswa\BerkasController::class, 'store'])
    ->name('berkas.store');

        Route::get('/pengumuman',[PengumumanController::class,'index'])
            ->name('pengumuman.index');

    });


// =============================
// VERIFIKATOR
// =============================
Route::middleware(['auth', 'role:verifikator'])->group(function () {

    Route::get('/verifikator/dashboard', [VerifikatorDashboardController::class, 'index'])
        ->name('verifikator.dashboard');

    Route::get('/verifikasi', [VerifikasiController::class, 'index'])
        ->name('verifikasi.index');

    Route::get('/verifikasi/{id}', [VerifikasiController::class, 'edit'])
        ->name('verifikasi.edit');

    Route::put('/verifikasi/{id}', [VerifikasiController::class, 'update'])
        ->name('verifikasi.update');

});