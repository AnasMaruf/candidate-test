<?php

use App\Http\Controllers\CltLayerController;
use App\Http\Controllers\CltLayupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::resource('supplier', SupplierController::class);
    Route::get('supplier/{supplier}/layups/export', [CltLayupController::class, 'export'])->name('supplier.layups.export');
    Route::get('supplier/{supplier}/layups/import-template', [CltLayupController::class, 'importTemplate'])->name('supplier.layups.import-template');
    Route::post('supplier/{supplier}/layups/import', [CltLayupController::class, 'import'])->name('supplier.layups.import');
    Route::resource('clt-layup', CltLayupController::class);
    Route::resource('clt-layer', CltLayerController::class);
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
