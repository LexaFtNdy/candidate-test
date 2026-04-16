<?php

use App\Http\Controllers\CltLayerController;
use App\Http\Controllers\CltLayupController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('suppliers.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('suppliers.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('suppliers', SupplierController::class);

    Route::prefix('suppliers/{supplier}')->name('suppliers.')->group(function () {
        Route::get('export', [ImportExportController::class, 'export'])->name('export');
        Route::get('import', [ImportExportController::class, 'showImportForm'])->name('import');
        Route::post('import/analyze', [ImportExportController::class, 'analyzeImport'])->name('import.analyze');
        Route::post('import/resolve', [ImportExportController::class, 'resolveConflicts'])->name('import.resolve');

        Route::resource('layups', CltLayupController::class)->except(['index', 'show']);

        Route::prefix('layups/{layup}')->name('layups.')->group(function () {
            Route::resource('layers', CltLayerController::class)->except(['index', 'show']);
        });
    });
});

require __DIR__.'/auth.php';
