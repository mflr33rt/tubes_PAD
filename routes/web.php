<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterData\CollectionPointController;
use App\Http\Controllers\MasterData\SourceController;
use App\Http\Controllers\MasterData\VendorController;
use App\Http\Controllers\MasterData\WasteCategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SortingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WasteCollectionController;
use Illuminate\Support\Facades\Route;

Route::get('/beranda', HomeController::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', DashboardController::class)->middleware('can:dashboard.view')->name('dashboard');

    /*
     * Tiap modul: lihat (index) butuh hak *.view, ubah data (create/store/edit/update/destroy) butuh *.manage.
     */
    $crud = function (string $uri, string $controller, string $module, string $param, string $name) {
        Route::resource($uri, $controller)->only(['index'])->names($name)->middleware("can:{$module}.view");
        Route::resource($uri, $controller)->except(['index', 'show'])->parameters([$uri => $param])->names($name)
            ->middleware("can:{$module}.manage");
    };

    $crud('pengumpulan', WasteCollectionController::class, 'collection', 'collection', 'collections');
    $crud('pemilahan', SortingController::class, 'sorting', 'sorting', 'sortings');
    $crud('transaksi', TransactionController::class, 'transaction', 'transaction', 'transactions');

    Route::prefix('master')->group(function () use ($crud) {
        $crud('sumber', SourceController::class, 'masterdata', 'source', 'sources');
        $crud('tps', CollectionPointController::class, 'masterdata', 'point', 'points');
        $crud('kategori', WasteCategoryController::class, 'masterdata', 'category', 'categories');
        $crud('vendor', VendorController::class, 'masterdata', 'vendor', 'vendors');
    });

    Route::middleware('can:report.view')->group(function () {
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor', [ReportController::class, 'export'])->name('reports.export');
    });
});
