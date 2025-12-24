<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Peminjaman\PeminjamanController;
use App\Http\Controllers\Service\ServiceController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Peminjaman\BarangController;
use App\Http\Controllers\Peminjaman\Admin\UserController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Arsip\DashboardController;
use App\Http\Controllers\Arsip\MailController;
use App\Http\Controllers\Arsip\UsersController;
use App\Http\Controllers\Arsip\MailClassificationController;
use App\Http\Controllers\Arsip\LetterTypeController;
use App\Http\Controllers\Arsip\AttachmentController;
use App\Http\Controllers\Arsip\WorkUnitController;


/*
|--------------------------------------------------------------------------
| Rute Utama & Autentikasi
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
})->name('landing');

Auth::routes(['register' => false]);

Route::post('register', [RegisterController::class, 'register'])->name('register');
Route::get('register/peminjaman', [RegisterController::class, 'showRegistrationForm'])->name('register.peminjaman');
Route::get('register/arsip', [RegisterController::class, 'showRegistrationForm'])->name('register.arsip');


/*
|--------------------------------------------------------------------------
| Rute Modul Peminjaman
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::prefix('peminjaman')->name('peminjaman.')->group(function () {
        Route::get('/', [PeminjamanController::class, 'index'])->name('index');
        Route::get('/create', [PeminjamanController::class, 'create'])->name('create');
        Route::post('/', [PeminjamanController::class, 'store'])->name('store');
    });
    Route::get('/peminjaman/{peminjaman}/surat', [PeminjamanController::class, 'surat'])->name('cetak.surat');
    Route::resource('barang', BarangController::class);
});


/*
|--------------------------------------------------------------------------
| Rute Modul Service
|--------------------------------------------------------------------------
*/
// Halaman utama saat modul diakses
Route::get('/service', [ServiceController::class, 'indexPublic'])->name('service.public.index');
// Halaman "Detail Barang" dari Navbar (daftar sederhana)
Route::get('/service/barang', [ServiceController::class, 'barangPublic'])->name('service.public.barang');
// Route untuk view photo - HARUS sebelum route dengan parameter {service}
Route::get('/service/photo/{service}/{type}', [ServiceController::class, 'viewPhoto'])->name('service.photo.view');
// Halaman detail spesifik dari tombol di dalam tabel
Route::get('/service/{service}', [ServiceController::class, 'showPublic'])->name('service.public.show');

// Rute admin tetap sama
Route::middleware(['auth', \Spatie\Permission\Middleware\RoleMiddleware::class . ':admin-service'])->prefix('admin/service')->name('service.admin.')->group(function () {
    Route::get('/', [ServiceController::class, 'indexAdmin'])->name('index');
    Route::get('/create', [ServiceController::class, 'create'])->name('create');
    Route::post('/', [ServiceController::class, 'store'])->name('store');
    Route::get('/{service}', [ServiceController::class, 'showAdmin'])->name('show');
    Route::get('/{service}/edit', [ServiceController::class, 'edit'])->name('edit');
    Route::put('/{service}', [ServiceController::class, 'update'])->name('update');
    Route::delete('/{service}', [ServiceController::class, 'destroy'])->name('destroy');
    Route::post('/{service}/confirm', [ServiceController::class, 'confirmRepair'])->name('confirmRepair');
});


/*
|--------------------------------------------------------------------------
| Rute Admin Global (Contoh: Manajemen User Peminjaman)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', \Spatie\Permission\Middleware\RoleMiddleware::class . ':admin-peminjaman'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('users.toggleAdmin');
    Route::post('/peminjaman/{peminjaman}/confirm-return', [PeminjamanController::class, 'confirmReturn'])->name('peminjaman.confirmReturn');
});



/*
|--------------------------------------------------------------------------
| Rute Modul Arsip Surat
|--------------------------------------------------------------------------
*/
Route::prefix('arsip')->name('arsip.')->group(function () {
    // RUTE PUBLIK (BISA DIAKSES TANPA LOGIN)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/mails', [MailController::class, 'index'])->name('mails.index');
    // Attachments (publik, kontrol akses di controller)
    Route::get('/attachments/{attachment}/download', [AttachmentController::class, 'download'])->name('attachments.download');
    Route::get('/attachments/{attachment}/view', [AttachmentController::class, 'view'])->name('attachments.view');

    // RUTE YANG MEMERLUKAN LOGIN
    Route::middleware('auth')->group(function () {
        // Routes spesifik HARUS sebelum route dengan parameter {mail}
        Route::get('/mails/print', [MailController::class, 'print'])->name('mails.print');
        Route::get('/mails/export/csv', [MailController::class, 'exportCsv'])->name('mails.export.csv');
        Route::get('/mails/create', [MailController::class, 'create'])->name('mails.create');
        Route::post('/mails', [MailController::class, 'store'])->name('mails.store');
        Route::get('/users/{user}/photo', [UsersController::class, 'photo'])->name('users.photo');

        // Trash (khusus admin-arsip)
        Route::middleware([\Spatie\Permission\Middleware\RoleMiddleware::class . ':admin-arsip'])->group(function () {
            Route::get('/mails/trashed', [MailController::class, 'trashed'])->name('mails.trashed');
            Route::post('/mails/{id}/restore', [MailController::class, 'restore'])->name('mails.restore');
            Route::delete('/mails/{id}/force-delete', [MailController::class, 'forceDelete'])->name('mails.force-delete');
            Route::post('/mails/bulk-delete', [MailController::class, 'bulkDestroy'])->name('mails.bulk-destroy');
            Route::post('/mails/bulk-restore', [MailController::class, 'bulkRestore'])->name('mails.bulk-restore');
            Route::delete('/mails/bulk-force-delete', [MailController::class, 'bulkForceDelete'])->name('mails.bulk-force-delete');
        });

        // Hapus surat
        Route::delete('/mails/{mail}', [MailController::class, 'destroy'])->name('mails.destroy');

        // Rute Admin Arsip
        Route::middleware([\Spatie\Permission\Middleware\RoleMiddleware::class . ':admin-arsip'])->group(function () {
            // Manajemen User
            Route::resource('users', UsersController::class)->except(['show']);

            // Manajemen Tipe/Klasifikasi
            // Trash, Restore, dan Force Delete routes harus sebelum resource
            Route::get('mail-classifications/trashed', [MailClassificationController::class, 'trashed'])->name('mail-classifications.trashed');
            Route::post('mail-classifications/{id}/restore', [MailClassificationController::class, 'restore'])->name('mail-classifications.restore');
            Route::delete('mail-classifications/{id}/force-destroy', [MailClassificationController::class, 'forceDestroy'])->name('mail-classifications.force-destroy');
            Route::resource('mail-classifications', MailClassificationController::class)->except(['show']);
            
            Route::get('letter-types/trashed', [LetterTypeController::class, 'trashed'])->name('letter-types.trashed');
            Route::post('letter-types/{id}/restore', [LetterTypeController::class, 'restore'])->name('letter-types.restore');
            Route::delete('letter-types/{id}/force-destroy', [LetterTypeController::class, 'forceDestroy'])->name('letter-types.force-destroy');
            Route::resource('letter-types', LetterTypeController::class)->except(['show']);

            // Manajemen Satuan Kerja
            Route::resource('work-units', WorkUnitController::class)->except(['show']);
        });
    });
    
    // Detail surat - HARUS DI AKHIR setelah semua route spesifik
    // Guest bisa akses tapi akan ditangani di controller
    Route::get('/mails/{mail}', [MailController::class, 'show'])->name('mails.show');
});