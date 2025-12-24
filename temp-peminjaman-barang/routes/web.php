<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Peminjaman\PeminjamanController;
use App\Http\Controllers\Peminjaman\BarangController;
use App\Http\Controllers\Peminjaman\Admin\UserController;
use Illuminate\Support\Facades\Auth;

/*
|------------------------------------------------------------------
--------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('peminjaman.index');
    }
    return view('welcome');
});

Auth::routes();

Route::get('/home', function() {
    return redirect()->route('peminjaman.index');
})->name('home');

// Peminjaman Routes (Authenticated Users)
Route::middleware('auth')->group(function () {
    Route::prefix('peminjaman')->name('peminjaman.')->group(function () {
        Route::get('/', [PeminjamanController::class, 'index'])->name('index');
        Route::get('/create', [PeminjamanController::class, 'create'])->name('create');
        Route::post('/', [PeminjamanController::class, 'store'])->name('store');
    });
    
    Route::get('/peminjaman/{peminjaman}/surat', [PeminjamanController::class, 'surat'])->name('cetak.surat');
    
    Route::resource('barang', BarangController::class);
});

// Admin Routes
Route::middleware(['auth', \Spatie\Permission\Middleware\RoleMiddleware::class . ':admin-peminjaman'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/toggle-admin', [UserController::class, 'toggleAdmin'])->name('users.toggleAdmin');
    Route::post('/peminjaman/{peminjaman}/confirm-return', [PeminjamanController::class, 'confirmReturn'])->name('peminjaman.confirmReturn');
});
