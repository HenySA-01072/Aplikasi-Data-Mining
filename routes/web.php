<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NaiveBayesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\InformasiHasilController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\Bk\KlasifikasiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AkurasiController;

/*
|--------------------------------------------------------------------------
| HALAMAN UMUM
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('naive_bayes.login');
})->name('login.form');

Route::post('/login', [AuthController::class, 'login'])->name('login');

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');

/*
|--------------------------------------------------------------------------
| BK — KLASIFIKASI (dulunya user dashboard)
|--------------------------------------------------------------------------
*/

Route::get('/user/dashboard', function () {
    return redirect()->route('bk.klasifikasi');
})->middleware(['auth'])->name('user.dashboard');

/*
|--------------------------------------------------------------------------
| IMPORT EXCEL
|--------------------------------------------------------------------------
*/

Route::post('/import-excel', [DashboardController::class, 'import'])
    ->name('import.excel');

/*
|--------------------------------------------------------------------------
| PROSES NAIVE BAYES
|--------------------------------------------------------------------------
*/

Route::get('/admin/proses_naive_bayes', [NaiveBayesController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.proses_naive_bayes');

Route::post('/dataset/upload-training', [DatasetController::class, 'uploadTraining'])
    ->name('dataset.upload-training');

Route::post('/dataset/upload-testing', [DatasetController::class, 'uploadTesting'])
    ->name('dataset.upload-testing');

Route::get('/dataset/check-training',   [DatasetController::class, 'checkTraining'])  ->name('dataset.check-training');
Route::get('/dataset/check-testing',    [DatasetController::class, 'checkTesting'])   ->name('dataset.check-testing');
Route::get('/dataset/preview-training', [DatasetController::class, 'previewTraining'])->name('dataset.preview-training');
Route::delete('/dataset/reset-training',[DatasetController::class, 'resetTraining'])  ->name('dataset.reset-training');
Route::delete('/dataset/reset-testing', [DatasetController::class, 'resetTesting'])   ->name('dataset.reset-testing');

Route::post('/naive-bayes/simpan-prior', [NaiveBayesController::class, 'simpanPrior'])
     ->name('naive-bayes.simpan-prior');

Route::get('/naive-bayes/get-prior', [NaiveBayesController::class, 'getPrior'])
     ->name('naive-bayes.get-prior');

Route::post('/naive-bayes/proses', [NaiveBayesController::class, 'proses'])
    ->middleware(['auth', 'role:admin'])
    ->name('naive-bayes.proses');

Route::post('/naive-bayes/simpan', [NaiveBayesController::class, 'simpan'])
    ->middleware(['auth', 'role:admin'])
    ->name('naive-bayes.simpan');

Route::post('/naive-bayes/hitung-akurasi', [AkurasiController::class, 'hitungAkurasi'])
    ->middleware(['auth', 'role:admin'])
    ->name('naive-bayes.hitung-akurasi');

Route::post('/naive-bayes/simpan-akurasi', [AkurasiController::class, 'simpanAkurasi'])
    ->middleware(['auth', 'role:admin'])
    ->name('naive-bayes.simpan-akurasi');

Route::get('/naive-bayes/riwayat', [NaiveBayesController::class, 'riwayatSesi'])
    ->middleware(['auth', 'role:admin'])
    ->name('naive-bayes.riwayat');

Route::get('/naive-bayes/sesi/{id}', [NaiveBayesController::class, 'detailSesi'])
    ->middleware(['auth', 'role:admin'])
    ->name('naive-bayes.detail-sesi');

/*
|--------------------------------------------------------------------------
| INFORMASI HASIL
|--------------------------------------------------------------------------
*/

Route::get('/admin/informasi-hasil', [InformasiHasilController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.informasi-hasil');

Route::get('/admin/informasi-hasil/data', [InformasiHasilController::class, 'getData'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.informasi-hasil.data');

/*
|--------------------------------------------------------------------------
| PENGATURAN
|--------------------------------------------------------------------------
*/

Route::get('/admin/pengaturan', [PengaturanController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.pengaturan');

Route::put('/admin/pengaturan/password-admin', [PengaturanController::class, 'updatePasswordAdmin'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.pengaturan.update-password-admin');

Route::post('/admin/pengaturan/tambah-bk', [PengaturanController::class, 'tambahBk'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.pengaturan.tambah-bk');

Route::put('/admin/pengaturan/reset-password-bk', [PengaturanController::class, 'resetPasswordBk'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.pengaturan.reset-password-bk');

Route::delete('/admin/pengaturan/hapus-bk/{id}', [PengaturanController::class, 'hapusBk'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.pengaturan.hapus-bk');

Route::prefix('bk')->middleware(['auth', 'role:bk'])->group(function () {
    Route::get('/klasifikasi',         [KlasifikasiController::class, 'index'])    ->name('bk.klasifikasi');
    Route::get('/klasifikasi/data',    [KlasifikasiController::class, 'getData'])  ->name('bk.klasifikasi.data');
    Route::get('/klasifikasi/metrics', [KlasifikasiController::class, 'getMetrics'])->name('bk.klasifikasi.metrics');

    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

   Route::post('/hitung-akurasi', [AkurasiController::class, 'hitungAkurasi'])
        ->name('hitung-akurasi');
 
    Route::post('/simpan-akurasi', [AkurasiController::class, 'simpanAkurasi'])
        ->name('simpan-akurasi');
 
});