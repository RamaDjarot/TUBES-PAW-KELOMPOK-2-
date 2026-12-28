<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;

// === ANGGOTA 3: KATALOG PUBLIK ===
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

// === ANGGOTA 1: AUTH & PROFIL ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');

    // Placeholder /home sementara sebelum Dashboard digabungkan
    Route::get('/home', function () {
        return redirect()->route('profile.index');
    })->name('home');
});

// === ANGGOTA 2: KATEGORI & MENU ===
Route::middleware(['auth', 'owner'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
    Route::resource('menus', MenuController::class)->except(['index', 'show']);
});

Route::middleware('auth')->group(function () {
    Route::get('/menus/{menu}/download-photo', [MenuController::class, 'downloadPhoto'])->name('menus.download');
    Route::resource('menus', MenuController::class)->only(['index', 'show']);
});

// === ANGGOTA 3: KASIR, RIWAYAT & STRUK PDF ===
Route::middleware('auth')->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/settle', [OrderController::class, 'settle'])->name('orders.settle');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/orders/{order}/receipt', [OrderController::class, 'receiptPdf'])->name('orders.receipt');
});

// === ANGGOTA 4: DASHBOARD & EXPORT ===
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

Route::middleware(['auth', 'owner'])->group(function () {
    Route::get('/orders-export/excel', [ReportController::class, 'exportExcel'])->name('orders.export.excel');
    Route::get('/orders-export/pdf', [ReportController::class, 'exportPdf'])->name('orders.export.pdf');
});
