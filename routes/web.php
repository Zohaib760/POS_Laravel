<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReceiptController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Request → Route → Controller → Model → Database → Response
|
*/

// ── Guest Routes (not logged in) ──────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Registration (separate URLs for admin/cashier)
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/register/admin', [AuthController::class, 'showRegister'])->defaults('role', 'admin')->name('register.admin');
    Route::get('/register/cashier', [AuthController::class, 'showRegister'])->defaults('role', 'cashier')->name('register.cashier');
    Route::post('/register', [AuthController::class, 'register']);
});

// Redirect root to dashboard (or login if not authenticated)
Route::get('/', function () {
    return redirect()->route('dashboard');
});



// ── Authenticated Routes ──────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (both roles)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Admin Only Routes ─────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        // Product Management (CRUD)
        Route::resource('products', ProductController::class)->except(['show']);

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');
    });

    // ── Both Admin & Cashier ──────────────────────────────────
    Route::middleware('role:admin,cashier')->group(function () {
        // POS
        Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
        Route::post('/pos/search', [POSController::class, 'searchProduct'])->name('pos.search');
        Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
        Route::get('/pos/receipt/{id}', [ReceiptController::class, 'receipt'])->name('receipt.show');
    });

    
});
