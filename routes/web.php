<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SparePartController; // Satu-satunya controller stok yang digunakan
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== ROUTE PUBLIK ====================
Route::get('/', [CompanyProfileController::class, 'index'])->name('home');
Route::get('/company-profile', [CompanyProfileController::class, 'index'])->name('company.profile');

// Route untuk halaman semua suku cadang
Route::get('/inventory/all', [App\Http\Controllers\CompanyProfileController::class, 'allSpareParts'])
     ->name('all-spareparts');

// ==================== ROUTE AUTH (Guest) ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\RegisteredUserController::class, 'store']);
});

// ==================== ROUTE ADMIN (Harus Login) ====================
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Transaksi
    Route::resource('transactions', TransactionController::class);
    // Pastikan metodenya POST dan URL-nya sesuai dengan yang dipanggil oleh fetch JavaScript
    Route::patch('/transactions/{id}/status', [TransactionController::class, 'updateStatus'])
        ->name('transactions.updateStatus');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    
    // =========================================================================
    // UTAMA: Pengelolaan Suku Cadang Menggunakan Route Inventory
    // Ditambahkan ->names('inventory') agar menghasilkan rute seperti inventory.index, inventory.edit, dll.
    // =========================================================================
    Route::get('/inventory', [SparePartController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/create', [SparePartController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [SparePartController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{id}/edit', [SparePartController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{id}', [SparePartController::class, 'update'])->name('inventory.update'); // Penting!
    Route::delete('/inventory/{id}', [SparePartController::class, 'destroy'])->name('inventory.destroy');
    Route::post('/inventory/stock-in', [SparePartController::class, 'stockIn'])->name('inventory.stockIn');

    // Laporan
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.exportPdf');

    // Manajemen Staff
    Route::resource('users', UserController::class);

    // =========================================================================
    // GRUP ROUTE ADMIN (Untuk Company Profile & Modifikasi Konten)
    // =========================================================================
    Route::prefix('admin')->name('admin.')->group(function () {
        // 1. Galeri Aktivitas
        Route::resource('activities', ActivityController::class);
        
        // 2. Tentang Kami (About) - SUDAH DIPERBAIKI (Grup ganda dihapus & menggunakan ID-less approach)
        Route::get('/about', [AboutController::class, 'index'])->name('about.index');
        Route::get('/about/edit', [AboutController::class, 'edit'])->name('about.edit');
        Route::put('/about', [AboutController::class, 'update'])->name('about.update');
        
        // 3. Layanan CRUD
        Route::resource('services', ServiceController::class)->names('services');
    });
    
    // Profil User
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [App\Http\Controllers\ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');

    // Logout
    Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
});