<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;

/*
|--------------------------------------------------------------------------
| Redirect Awal
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/dashboard');
});

/*
|--------------------------------------------------------------------------
| Dashboard (SEMUA USER LOGIN BISA AKSES)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| ITEMS (CRUD)
|--------------------------------------------------------------------------
*/
/*
|--------------------------------------------------------------------------
| ITEMS (ROLE BASED)
|--------------------------------------------------------------------------
*/

// USER (hanya lihat)
Route::middleware(['auth'])->group(function () {

    // 🔥 TARUH INI DULU
    Route::get('/items', [ItemController::class, 'index'])->name('items.index');

});

// ADMIN (full akses)
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/items/create', [ItemController::class, 'create'])->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');

    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');

    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    Route::put('/items/{item}/kondisi', [ItemController::class, 'updateKondisi'])
        ->name('items.updateKondisi');
});

// PALING BAWAH (WAJIB)
Route::middleware(['auth'])->group(function () {
    Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');
});
/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| LAPORAN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

    // 🔒 hanya admin
    Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/laporan/riwayat', [LaporanController::class, 'riwayat'])
        ->name('laporan.riwayat');

    Route::get('/laporan/riwayat/export', [LaporanController::class, 'exportRiwayat'])
        ->name('laporan.riwayat.export');
});
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard');
    });
});

/*
|--------------------------------------------------------------------------
| OPTIONAL: REDIRECT TYPO
|--------------------------------------------------------------------------
*/
Route::redirect('/lapoean', '/laporan', 301);

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN, REGISTER, dll)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';