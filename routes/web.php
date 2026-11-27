
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TransaksiController;

/*
|--------------------------------------------------------------------------
| Halaman Login
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

/*
|--------------------------------------------------------------------------
| Halaman Setelah Login
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard Admin dan Kasir
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Khusus Admin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        // Data Layanan
        Route::get('/layanan', [LayananController::class, 'index'])
            ->name('layanan.index');

        Route::post('/layanan', [LayananController::class, 'store'])
            ->name('layanan.store');

        Route::put('/layanan/{layanan}', [LayananController::class, 'update'])
            ->name('layanan.update');

        Route::delete('/layanan/{layanan}', [LayananController::class, 'destroy'])
            ->name('layanan.destroy');

        // Laporan
        Route::get('/laporan', [TransaksiController::class, 'laporan'])
            ->name('laporan.index');
    });

    /*
    |--------------------------------------------------------------------------
    | Transaksi Admin dan Kasir
    |--------------------------------------------------------------------------
    */

    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    Route::post('/transaksi', [TransaksiController::class, 'store'])
        ->name('transaksi.store');

    Route::patch('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])
        ->name('transaksi.status');

    Route::delete('/transaksi/{transaksi}', [TransaksiController::class, 'destroy'])
        ->name('transaksi.destroy');
});
