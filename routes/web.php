<?php

use App\Http\Controllers\ExportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\LayerConflictController;
use App\Http\Controllers\LayerController;
use App\Http\Controllers\LayupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //route import
    Route::post('/supplier/{supplier_id}/import', [ImportController::class, 'import_by_supplier'])->name('supplier.import-layups');

    //route export
    Route::get('/supplier/{supplier_id}/export', [ExportController::class, 'export_by_supplier'])->name('supplier.export-layups');

    //verify
    Route::get('/layup/check-name', [LayupController::class, 'check_name'])->name('layup.check-name');
    Route::get('/supplier/search', [SupplierController::class, 'search_name'])->name('supplier.search');

    Route::resource('suppliers', SupplierController::class)->names([
        'index'   => 'suppliers.index',
        'create'  => 'suppliers.create',
        'store'   => 'suppliers.store',
        'show'    => 'suppliers.show',
        'edit'    => 'suppliers.edit',
        'update'  => 'suppliers.update',
        'destroy' => 'suppliers.destroy',
    ]);

    Route::resource('layups', LayupController::class)->names([
        'index'   => 'layups.index',
        'create'  => 'layups.create',
        'store'   => 'layups.store',
        'show'    => 'layups.show',
        'edit'    => 'layups.edit',
        'update'  => 'layups.update',
        'destroy' => 'layups.destroy',
    ]);
    Route::get('/layup/{layup_id}/duplicate', [LayupController::class, 'create_duplicate'])->name('layup.create-duplicate');

    Route::resource('layers', LayerController::class)->names([
        'index'   => 'layers.index',
        'create'  => 'layers.create',
        'store'   => 'layers.store',
        'show'    => 'layers.show',
        'edit'    => 'layers.edit',
        'update'  => 'layers.update',
        'destroy' => 'layers.destroy',
    ]);

    //conflict
    Route::get('/supplier/{supplier_id}/layer-conflicts/view', [LayerConflictController::class, 'index']);
    Route::post('/conflict/{layup_id}/resolve', [LayerConflictController::class, 'resolve']);
});

require __DIR__ . '/auth.php';
