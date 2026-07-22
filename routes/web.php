<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\HistoryController;

Route::redirect('/', '/warehouses');

// Guest Routes (Hanya bisa diakses jika belum login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated Routes (Harus login dulu)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/warehouses', [WarehouseController::class, 'index'])->name('warehouse.index');
    Route::post('/warehouses', [WarehouseController::class, 'store'])->name('warehouse.store');
    Route::put('/warehouses/{warehouse}', [WarehouseController::class, 'update'])->name('warehouse.update');
    Route::delete('/warehouses/{warehouse}', [WarehouseController::class, 'destroy'])->name('warehouse.destroy');
    Route::get('/warehouses/{warehouse}', [ProductController::class, 'index'])->name('warehouse.show');
    Route::post('/warehouses/{warehouse}/products', [ProductController::class, 'store'])->name('product.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('product.update');
    Route::post('/products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])->name('product.adjust-stock');
    
    // Halaman Stok Kosong
    Route::get('/warehouses/{warehouse}/empty-stock', [ProductController::class, 'emptyStock'])->name('warehouse.empty-stock');
    Route::get('/warehouses/{warehouse}/target-products', [TransferController::class, 'getTargetProducts'])->name('transfer.target-products');
    Route::post('/warehouses/{warehouse}/transfer', [TransferController::class, 'process'])->name('transfer.process');

    // History Route
    Route::get('/warehouses/{warehouse}/histories', [HistoryController::class, 'index'])->name('history.index');
});
