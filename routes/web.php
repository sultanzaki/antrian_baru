<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/tv', function () {
    return view('tv');
})->name('tv');

Route::get('/touchscreen', function () {
    return view('touchscreen');
})->name('touchscreen');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Dashboard bisa dikunjungi siapapun yang terautentikasi
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Statistik hanya bisa diakses oleh admin dan super-admin
    Route::middleware('role:admin|super-admin')->group(function () {
        Route::get('/statistik', [DashboardController::class, 'statistik'])->name('statistik');
    });

    // Informasi hanya bisa diakses oleh super-admin
    Route::middleware('role:super-admin')->group(function () {
        Route::get('/pengaturan', [DashboardController::class, 'informasi'])->name('pengaturan');
    });
    // Informasi hanya bisa diakses oleh super-admin
    Route::middleware('role:super-admin')->group(function () {
        Route::get('/layanan', [DashboardController::class, 'layanan'])->name('layanan');
    });
    // Informasi hanya bisa diakses oleh super-admin
    Route::middleware('role:super-admin')->group(function () {
        Route::get('/loket', [DashboardController::class, 'loket'])->name('loket');
    });
    // Informasi hanya bisa diakses oleh super-admin (/log)
    Route::middleware('role:super-admin')->group(function () {
        Route::get('/log', [DashboardController::class, 'log'])->name('log');
    });
});
