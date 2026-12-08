<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;


Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
Route::patch('/products/{product}/stock-out',[ProductController::class, 'stockOut'])->name('products.stock-out');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
Route::get('/movements', [StockMovementController::class, 'index'])->name('movements.index');
Route::patch('/products/{product}/adjust', [ProductController::class, 'adjustStock'])->name('products.adjust');
Route::patch('/products/{product}/details', [ProductController::class, 'updateDetails'])->name('products.updateDetails');
Route::get('/reports/lowstock', [ReportController::class, 'lowstock'])->name('reports.index');
Route::get('/reports/low-stock/export', [ReportController::class, 'exportLowStockCsv'])->name('reports.lowStock.export');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');