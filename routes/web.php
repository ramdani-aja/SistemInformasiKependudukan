<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\InformasiWargaController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PetaKomplekController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WargaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC LANDING PAGE
|--------------------------------------------------------------------------
| Selalu bisa diakses publik meskipun sudah login.
*/
Route::get('/', [UserController::class, 'home'])->name('home');
Route::get('/kegiatan/{kegiatan}/foto', [KegiatanController::class, 'photo'])
    ->name('kegiatan.photo');

Route::middleware(['IsLoggedIn', 'throttle:30,1'])->group(function () {
    Route::get('/warga/search', [UserController::class, 'searchWarga'])
        ->name('warga.search');
});

/*
|--------------------------------------------------------------------------
| HALAMAN GUEST (LOGIN & REGISTRASI)
|--------------------------------------------------------------------------
| Hanya bisa diakses pengunjung yang belum login.
*/
Route::middleware(['IsGuest'])->group(function () {
    Route::view('/login', 'auth.login')
        ->name('login');

    Route::post('/login', [UserController::class, 'authenticate'])
        ->name('login.authenticate');

    Route::get('/register', [UserController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [UserController::class, 'register'])
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| LOGOUT (Untuk User yang sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware(['IsLoggedIn'])->group(function () {
    Route::post('/logout', [UserController::class, 'logout'])
        ->name('logout.store');
});

/*
|--------------------------------------------------------------------------
| HALAMAN WARGA
|--------------------------------------------------------------------------
*/
Route::middleware(['IsLoggedIn', 'IsWarga'])->group(function () {
    Route::get('/warga/dashboard', [UserController::class, 'wargaDashboard'])
        ->name('warga.dashboard');
    Route::get('/warga/lengkapi-data', [WargaController::class, 'lengkapiDataForm'])
        ->name('warga.lengkapi-data');
    Route::post('/warga/lengkapi-data', [WargaController::class, 'lengkapiDataSubmit'])
        ->name('warga.lengkapi-data.store');
    Route::get('/warga/profil', [WargaController::class, 'myProfile'])
        ->name('warga.profil');
    Route::get('/warga/profil/edit', [WargaController::class, 'wargaEdit'])
        ->name('warga.profil.edit');
    Route::put('/warga/profil', [WargaController::class, 'wargaUpdate'])
        ->name('warga.profil.update');

    Route::get('/warga/pengumuman', [InformasiWargaController::class, 'pengumuman'])
        ->name('warga.pengumuman.index');
    Route::get('/warga/pengumuman/{pengumuman}', [InformasiWargaController::class, 'detailPengumuman'])
        ->name('warga.pengumuman.show');

    Route::get('/warga/kegiatan', [InformasiWargaController::class, 'kegiatan'])
        ->name('warga.kegiatan.index');
    Route::get('/warga/kegiatan/{kegiatan}', [InformasiWargaController::class, 'detailKegiatan'])
        ->name('warga.kegiatan.show');

    Route::get('/warga/data-warga', [WargaController::class, 'index'])
        ->name('warga.data-warga');

    Route::get('/warga/peta-komplek', [PetaKomplekController::class, 'index'])
        ->name('warga.peta-komplek');
});

/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['IsLoggedIn', 'IsAdmin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data Warga
    Route::get('/data-warga', [WargaController::class, 'index'])
        ->name('data-warga');

    Route::get('/data-warga/data', [WargaController::class, 'datatable'])
        ->name('data-warga.data');

    Route::get('/data-warga/excel', [WargaController::class, 'exportExcel'])
        ->name('data-warga.excel');

    Route::get('/data-warga/pdf', [WargaController::class, 'exportPdf'])
        ->name('data-warga.pdf');

    Route::get('/tambah-data-warga', [WargaController::class, 'create'])
        ->name('tambah-data-warga');

    Route::post('/tambah-data-warga', [WargaController::class, 'store'])
        ->name('tambah-data-warga.store');

    Route::get('/data-warga/{id}', [WargaController::class, 'show'])
        ->name('data-warga.show');

    Route::get('/data-warga/{id}/edit', [WargaController::class, 'edit'])
        ->name('data-warga.edit');

    Route::put('/data-warga/{id}', [WargaController::class, 'update'])
        ->name('data-warga.update');

    Route::delete('/data-warga/{id}', [WargaController::class, 'destroy'])
        ->name('data-warga.destroy');

    Route::post('/data-warga/{id}/approve', [WargaController::class, 'approveData'])
        ->name('data-warga.approve');

    Route::post('/data-warga/{id}/reject', [WargaController::class, 'rejectData'])
        ->name('data-warga.reject');

    // Peta Komplek
    Route::get('/peta-komplek', [PetaKomplekController::class, 'index'])
        ->name('peta-komplek');

    // Pengelolaan dokumen warga.
    Route::get('/dokumen/keluarga/{keluarga}/kk', [DokumenController::class, 'downloadFamilyCard'])
        ->name('dokumen.keluarga.download');

    Route::get('/dokumen/{dokumen}/download', [DokumenController::class, 'download'])
        ->name('dokumen.download');

    Route::delete('/dokumen/{dokumen}', [DokumenController::class, 'destroy'])
        ->name('dokumen.destroy');

    // Halaman Admin & Manajemen Akun Warga
    Route::view('/admin', 'admin.admin')
        ->name('admin');

    Route::put('/admin/profile', [UserController::class, 'updateAdminProfile'])
        ->name('admin.profile.update');

    Route::put('/admin/password', [UserController::class, 'updateAdminPassword'])
        ->name('admin.password.update');

    Route::get('/admin/users', [UserController::class, 'adminUsers'])
        ->name('admin.users');

    Route::post('/admin/users/{id}/approve', [UserController::class, 'approveUser'])
        ->name('admin.users.approve');

    Route::post('/admin/users/{id}/reject', [UserController::class, 'rejectUser'])
        ->name('admin.users.reject');

    // Pengumuman.
    Route::get('/admin/pengumuman', [PengumumanController::class, 'index'])
        ->name('admin.pengumuman.index');
    Route::get('/admin/pengumuman/create', [PengumumanController::class, 'create'])
        ->name('admin.pengumuman.create');
    Route::post('/admin/pengumuman', [PengumumanController::class, 'store'])
        ->name('admin.pengumuman.store');
    Route::get('/admin/pengumuman/{pengumuman}/edit', [PengumumanController::class, 'edit'])
        ->name('admin.pengumuman.edit');
    Route::put('/admin/pengumuman/{pengumuman}', [PengumumanController::class, 'update'])
        ->name('admin.pengumuman.update');
    Route::delete('/admin/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])
        ->name('admin.pengumuman.destroy');

    // Kegiatan lingkungan.
    Route::get('/admin/kegiatan', [KegiatanController::class, 'index'])
        ->name('admin.kegiatan.index');
    Route::get('/admin/kegiatan/create', [KegiatanController::class, 'create'])
        ->name('admin.kegiatan.create');
    Route::post('/admin/kegiatan', [KegiatanController::class, 'store'])
        ->name('admin.kegiatan.store');
    Route::get('/admin/kegiatan/{kegiatan}/edit', [KegiatanController::class, 'edit'])
        ->name('admin.kegiatan.edit');
    Route::put('/admin/kegiatan/{kegiatan}', [KegiatanController::class, 'update'])
        ->name('admin.kegiatan.update');
    Route::delete('/admin/kegiatan/{kegiatan}', [KegiatanController::class, 'destroy'])
        ->name('admin.kegiatan.destroy');
});
