<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\Auth\AuthController;

// Welcome / Landing Page (public)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Authentication Routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (must be authenticated)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes (must be authenticated)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Items / Inventory
    Route::resource('items', InventoryController::class)->except(['show']);
    Route::get('/items/{item}', [InventoryController::class, 'show'])->name('items.show');
    Route::get('/items/{item}/stock-in', [InventoryController::class, 'stockInForm'])->name('items.stock-in-form');
    Route::post('/items/{item}/stock-in', [InventoryController::class, 'stockIn'])->name('items.stock-in');
    Route::get('/items/{item}/stock-out', [InventoryController::class, 'stockOutForm'])->name('items.stock-out-form');
    Route::post('/items/{item}/stock-out', [InventoryController::class, 'stockOut'])->name('items.stock-out');

    // Suppliers
    Route::resource('suppliers', SupplierController::class);

    // Transactions
    Route::get('/transactions', [StockTransactionController::class, 'index'])->name('transactions.index');
});
