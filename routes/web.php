<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Middleware\RoleCheck;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES (Bisa diakses tanpa login)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/event/{slug}', [HomeController::class, 'show'])->name('event.show');


/*
|--------------------------------------------------------------------------
| 2. AUTHENTICATED ROUTES (Harus login dulu, semua role bisa masuk)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard Utama
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Alur Pembelian Tiket & Checkout
    Route::post('/checkout/{slug}', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/payment/{code}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/payment-process/{code}', [CheckoutController::class, 'pay'])->name('checkout.pay');
    Route::get('/checkout/failed/{slug}', [CheckoutController::class, 'failed'])->name('checkout.failed');

    // Tiket Wallet (Milik User)
    Route::get('/my-tickets', [TicketController::class, 'index'])->name('tickets.index');

    // Manajemen Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| 3. SHADOW ADMIN ROUTES (Kru Lapangan / Gatekeeper / Scan Tiket)
|--------------------------------------------------------------------------
| Hanya bisa diakses oleh admin utama atau gatekeeper/shadow_admin
*/
Route::middleware(['auth', RoleCheck::class . ':admin,gatekeeper'])->group(function () {
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan/validate', [ScanController::class, 'validateQr'])->name('scan.validate');
});


/*
|--------------------------------------------------------------------------
| 4. MAIN & SUPER ADMIN ROUTES (Kelola Event / CRUD)
|--------------------------------------------------------------------------
| Route otomatis dapet prefix '/admin' dan nama route depannya 'admin.'
*/
Route::middleware(['auth', RoleCheck::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', AdminEventController::class);
});


/*
|--------------------------------------------------------------------------
| 5. AUTHENTICATION ROUTES (Bawaan Laravel Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
