<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Service\ServiceController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes - Perbaikan Barang (Service)
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [ServiceController::class, 'indexPublic'])->name('service.public.index');
Route::get('/barang', [ServiceController::class, 'barangPublic'])->name('service.public.barang');
Route::get('/photo/{service}/{type}', [ServiceController::class, 'viewPhoto'])->name('service.photo.view');
Route::get('/service/{service}', [ServiceController::class, 'showPublic'])->name('service.public.show');

Auth::routes(['register' => false]); // No public registration

// Admin Routes
Route::middleware(['auth', \Spatie\Permission\Middleware\RoleMiddleware::class . ':admin-service'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [ServiceController::class, 'indexAdmin'])->name('index');
    Route::get('/create', [ServiceController::class, 'create'])->name('create');
    Route::post('/', [ServiceController::class, 'store'])->name('store');
    Route::get('/{service}', [ServiceController::class, 'showAdmin'])->name('show');
    Route::get('/{service}/edit', [ServiceController::class, 'edit'])->name('edit');
    Route::put('/{service}', [ServiceController::class, 'update'])->name('update');
    Route::delete('/{service}', [ServiceController::class, 'destroy'])->name('destroy');
    Route::post('/{service}/confirm', [ServiceController::class, 'confirmRepair'])->name('confirmRepair');
});

Route::get('/home', function() {
    return redirect()->route('service.public.index');
})->name('home');
