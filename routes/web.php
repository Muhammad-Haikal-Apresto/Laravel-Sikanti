<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DokumenLainnyaController;
use App\Http\Controllers\DokumenSuratController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\ValidasiKegiatanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArsiparisDashboardController;
use App\Http\Controllers\PimpinanDashboardController;
use Mews\Captcha\Captcha;


Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::get('/reload-captcha', function () {
    return response()->json([
        'captcha' => captcha_img('flat'),
    ]);
});


});
Route::middleware(RoleMiddleware::class . ':Admin,Arsiparis')->group(function () {
    Route::resource('categories', CategoryController::class);
    // Pindahkan ke arsip inaktif
Route::patch('/kegiatan/{id}/arsipkan', [KegiatanController::class, 'arsipkan'])->name('kegiatan.arsipkan');
// Mengembalikan dokumen dari arsip inaktif
Route::patch('/kegiatan/{id}/kembalikan', [KegiatanController::class, 'kembalikan'])->name('kegiatan.kembalikan');

// Lihat daftar arsip inaktif
Route::get('/arsip-inaktif', [KegiatanController::class, 'arsipInaktif'])->name('kegiatan.arsip_inaktif');

});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/profil', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profil/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [App\Http\Controllers\ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::resource('dokumen_lainnya', DokumenLainnyaController::class);
    Route::resource('dokumen_surat', DokumenSuratController::class);
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');

Route::get('/kegiatan/monitoring', [KegiatanController::class, 'monitoring'])->name('kegiatan.monitoring');
Route::get('/validasi/riwayat/{kegiatan}', [ValidasiKegiatanController::class, 'riwayat'])->name('validasi.riwayat');
Route::get('/kegiatan/{id}', [KegiatanController::class, 'show'])->name('kegiatan.show');

Route::get('/kegiatan/create/tahap-1', [KegiatanController::class, 'tahap1'])->name('kegiatan.tahap1');
Route::post('/kegiatan/create/tahap-1', [KegiatanController::class, 'storeTahap1'])->name('kegiatan.store.tahap1');
Route::get('/kegiatan/{id}/revisi/tahap1', [KegiatanController::class, 'formRevisiTahap1'])->name('kegiatan.revisi.tahap1');
Route::post('/kegiatan/{id}/revisi/tahap1', [KegiatanController::class, 'submitRevisiTahap1'])->name('kegiatan.revisi.submit.tahap1');
Route::get('/kegiatan/{id}/edit/tahap1', [KegiatanController::class, 'editTahap1'])->name('kegiatan.edit.tahap1');
Route::put('/kegiatan/{id}/tahap1', [KegiatanController::class, 'updateTahap1'])->name('kegiatan.update.tahap1');

Route::get('/validasi', [ValidasiKegiatanController::class, 'index'])->name('validasi.index');
Route::get('/validasi/{kegiatan}/{tahap}', [ValidasiKegiatanController::class, 'form'])->name('validasi.form');
Route::post('/validasi/{kegiatan}/{tahap}', [ValidasiKegiatanController::class, 'store'])->name('validasi.store');



Route::get('/kegiatan/{id}/tahap2', [KegiatanController::class, 'tahap2'])->name('kegiatan.tahap2');
Route::post('/kegiatan/{id}/tahap2', [KegiatanController::class, 'storeTahap2'])->name('kegiatan.store.tahap2');
Route::get('/kegiatan/{id}/revisi/tahap2', [KegiatanController::class, 'formRevisiTahap2'])->name('kegiatan.revisi.tahap2');
Route::post('/kegiatan/{id}/revisi/tahap2', [KegiatanController::class, 'submitRevisiTahap2'])->name('kegiatan.revisi.submit.tahap2');
Route::get('/kegiatan/{id}/edit/tahap2', [KegiatanController::class, 'editTahap2'])->name('kegiatan.edit.tahap2');
Route::put('/kegiatan/{id}/tahap2', [KegiatanController::class, 'updateTahap2'])->name('kegiatan.update.tahap2');


Route::get('/kegiatan/{id}/tahap3', [KegiatanController::class, 'tahap3'])->name('kegiatan.tahap3');
Route::post('/kegiatan/{id}/tahap3', [KegiatanController::class, 'storeTahap3'])->name('kegiatan.store.tahap3');
Route::get('/kegiatan/{id}/revisi/tahap3', [KegiatanController::class, 'formRevisiTahap3'])->name('kegiatan.revisi.tahap3');
Route::post('/kegiatan/{id}/revisi/tahap3', [KegiatanController::class, 'submitRevisiTahap3'])->name('kegiatan.revisi.submit.tahap3');
Route::get('/kegiatan/{id}/edit/tahap3', [KegiatanController::class, 'editTahap3'])->name('kegiatan.edit.tahap3');
Route::put('/kegiatan/{id}/tahap3', [KegiatanController::class, 'updateTahap3'])->name('kegiatan.update.tahap3');

Route::get('/kegiatan/{id}/tahap4', [KegiatanController::class, 'tahap4'])->name('kegiatan.tahap4');
Route::post('/kegiatan/{id}/tahap4', [KegiatanController::class, 'storeTahap4'])->name('kegiatan.store.tahap4');
Route::get('/kegiatan/{id}/revisi/tahap4', [KegiatanController::class, 'formRevisiTahap4'])->name('kegiatan.revisi.tahap4');
Route::post('/kegiatan/{id}/revisi/tahap4', [KegiatanController::class, 'submitRevisiTahap4'])->name('kegiatan.revisi.submit.tahap4');
Route::get('/kegiatan/{id}/edit/tahap4', [KegiatanController::class, 'editTahap4'])->name('kegiatan.edit.tahap4');
Route::put('/kegiatan/{id}/tahap4', [KegiatanController::class, 'updateTahap4'])->name('kegiatan.update.tahap4');


Route::get('/dokumen-lainnya/export-excel', [DokumenLainnyaController::class, 'exportExcel'])
    ->name('dokumen-lainnya.export-excel');

Route::get('/dokumen-surat/export', [DokumenSuratController::class, 'exportExcel'])->name('dokumen_surat.export');

Route::get('/kegiatan/export/aktif', [KegiatanController::class, 'exportAktif'])->name('kegiatan.export.aktif');
Route::get('/kegiatan/export/arsip', [KegiatanController::class, 'exportArsip'])->name('kegiatan.export.arsip');

    Route::middleware(RoleMiddleware::class . ':Admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::patch('/users/{id}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');


    });

    Route::middleware(RoleMiddleware::class . ':Arsiparis')->group(function () {
        Route::get('/arsiparis/dashboard', [ArsiparisDashboardController::class, 'index'])->name('arsiparis.dashboard');
    });

    Route::middleware(RoleMiddleware::class . ':Kepala Balai,Pejabat Pembuat Komitmen,Satuan Pengawas Internal,Pejabat Pelaporan')->group(function () {
    Route::get('/pimpinan/dashboard', [PimpinanDashboardController::class, 'index'])->name('pimpinan.dashboard');
});

    Route::middleware(RoleMiddleware::class . ':Pegawai')->group(function () {
        Route::get('/pegawai/dashboard', [DashboardController::class, 'index'])->name('pegawai.dashboard');
    });
});

Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
