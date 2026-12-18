<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FiberOpticController;
use App\Http\Controllers\TiangFoController;
use Illuminate\Support\Facades\Auth;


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



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'prevent-back-history', // tambahkan ini
])->group(function () {
    Route::get('/dashboard', [LokasiController::class, 'dashboard'])->name('dashboard');
    Route::resource('lokasi', \App\Http\Controllers\LokasiController::class);
    Route::post('/admin/lokasi/store', [LokasiController::class, 'store'])->name('lokasi.store');
});

Route::get('/', function () {
    $stats = \App\Services\StatistikService::getHomeStats();

    $bgFiles = glob(public_path('img/bg*.*'));
    sort($bgFiles);
    $heroImages = array_map(function ($path) {
        return asset('img/' . basename($path));
    }, $bgFiles);

    if (empty($heroImages)) {
        $heroImages = [asset('img/bg.jpeg')];
    }

    return view('user.index', compact('stats', 'heroImages'));
});

Route::get('/maps', [LokasiController::class, 'lokasi'])->name('admin.locations');

// Route::get('/admin/lokasi', [LokasiController::class, 'index'])->name('admin.locations');


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'is_admin',
    'prevent-back-history'
])->prefix('admin')->name('admin.')->group(function () {

    Route::get('dashboard', [LokasiController::class, 'dashboard'])->name('dashboard');
    Route::get('/locations', [LokasiController::class, 'index'])->name('locations');
    Route::post('/lokasi', [LokasiController::class, 'store'])->name('lokasi.store');
    Route::get('/lokasi/{id}', [LokasiController::class, 'show'])->name('lokasi.show');
    Route::get('/lokasi/{id}/edit', [LokasiController::class, 'edit'])->name('lokasi.edit');
    Route::put('/lokasi/{id}', [LokasiController::class, 'update'])->name('lokasi.update');
    Route::delete('/lokasi/{id}', [LokasiController::class, 'destroy'])->name('lokasi.destroy');
    Route::get('/lokasi-export', [ExportController::class, 'export'])->name('lokasi.export');
    Route::post('/lokasi-import', [ImportController::class, 'import'])->name('lokasi.import');
    Route::delete('/locations/delete-selected', [LokasiController::class, 'deleteSelected'])->name('locations.deleteSelected');
    Route::get('/lokasi-import-form', [ImportController::class, 'showForm'])->name('lokasi.import.form');
    Route::get('/pengingat-sewa', [LokasiController::class, 'pengingatSewa'])->name('pengingat-sewa.index');
    Route::get('/search-locations', [PlaceController::class, 'search'])->name('search-locations');
    Route::get('/lokasi/{id}', [LokasiController::class, 'detail'])->name('lokasi.detail');
    Route::post('/admin/store', [PlaceController::class, 'mapStore'])->name('admin.map.store');
    Route::get('/admin/data', [PlaceController::class, 'getAll'])->name('admin.map.data');

    // Fiber Optic Routes
    Route::get('/fiber-optic', [FiberOpticController::class, 'index'])->name('fiber-optic.index');
    Route::post('/fiber-optic', [FiberOpticController::class, 'store'])->name('fiber-optic.store');
    Route::get('/fiber-optic/data', [FiberOpticController::class, 'getMapData'])->name('fiber-optic.data');
    Route::get('/fiber-optic/download-template', [FiberOpticController::class, 'downloadTemplate'])->name('fiber-optic.download-template');
    Route::get('/fiber-optic/export', [FiberOpticController::class, 'export'])->name('fiber-optic.export');
    Route::post('/fiber-optic/import-excel-preview', [FiberOpticController::class, 'importExcelPreview'])->name('fiber-optic.import-excel-preview');
    Route::post('/fiber-optic/import-excel-confirm', [FiberOpticController::class, 'importExcelConfirm'])->name('fiber-optic.import-excel-confirm');
    Route::post('/fiber-optic/import-pdf-preview', [FiberOpticController::class, 'importPdfPreview'])->name('fiber-optic.import-pdf-preview');
    Route::post('/fiber-optic/import-pdf-confirm', [FiberOpticController::class, 'importPdfConfirm'])->name('fiber-optic.import-pdf-confirm');
    Route::delete('/fiber-optic/delete-selected', [FiberOpticController::class, 'deleteSelected'])->name('fiber-optic.delete-selected');
    Route::delete('/fiber-optic/delete-all', [FiberOpticController::class, 'deleteAll'])->name('fiber-optic.delete-all');
    Route::get('/fiber-optic/{id}', [FiberOpticController::class, 'show'])->name('fiber-optic.show');
    Route::put('/fiber-optic/{id}', [FiberOpticController::class, 'update'])->name('fiber-optic.update');
    Route::delete('/fiber-optic/{id}', [FiberOpticController::class, 'destroy'])->name('fiber-optic.destroy');

    // Tiang FO Routes
    Route::get('/tiang-fo', [TiangFoController::class, 'index'])->name('tiang-fo.index');
    Route::get('/tiang-fo-map', [TiangFoController::class, 'mapView'])->name('tiang-fo.map');
    Route::post('/tiang-fo', [TiangFoController::class, 'store'])->name('tiang-fo.store');
    Route::get('/tiang-fo/data', [TiangFoController::class, 'getMapData'])->name('tiang-fo.data');
    Route::get('/tiang-fo/export-excel', [TiangFoController::class, 'exportExcel'])->name('tiang-fo.export-excel');
    Route::get('/tiang-fo/download-template', [TiangFoController::class, 'downloadTemplate'])->name('tiang-fo.download-template');
    Route::post('/tiang-fo/import-excel-preview', [TiangFoController::class, 'importExcelPreview'])->name('tiang-fo.import-excel-preview');
    Route::post('/tiang-fo/import-excel-confirm', [TiangFoController::class, 'importExcelConfirm'])->name('tiang-fo.import-excel-confirm');
    Route::delete('/tiang-fo/delete-selected', [TiangFoController::class, 'deleteSelected'])->name('tiang-fo.delete-selected');
    Route::delete('/tiang-fo/delete-all', [TiangFoController::class, 'deleteAll'])->name('tiang-fo.delete-all');
    Route::get('/tiang-fo/{id}', [TiangFoController::class, 'show'])->name('tiang-fo.show');
    Route::put('/tiang-fo/{id}', [TiangFoController::class, 'update'])->name('tiang-fo.update');
    Route::delete('/tiang-fo/{id}', [TiangFoController::class, 'destroy'])->name('tiang-fo.destroy');
});
// Public API: get desa list by kecamatan (for cascading dropdown)
Route::get('/api/wilayah/desa/{kecamatan}', [LokasiController::class, 'getDesa'])->name('api.wilayah.desa');
// Public & Admin API: analisis jarak & menara terdekat (Haversine)
Route::match(['get', 'post'], '/api/menara/terdekat', [LokasiController::class, 'analisisJarak'])->name('api.menara.terdekat');

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/reload-captcha', function () {
    return response()->json(['captcha' => captcha_src('flat')]);
})->name('reload.captcha');

Route::get('/redirect', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('dashboard');
});
Route::redirect('/admin', '/admin/dashboard');


Route::middleware(['auth'])->group(function () {
    Route::resource('admin', AdminController::class);
});
