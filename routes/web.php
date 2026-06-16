<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Middleware\RoleCheck;

// ... route home yang lama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route baru untuk detail event
Route::get('/event/{slug}', [HomeController::class, 'show'])->name('event.show');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // Proses Beli Tiket (POST form)
    Route::post('/checkout/{slug}', [CheckoutController::class, 'store'])->name('checkout.store');

    // Halaman Bayar (GET)
    Route::get('/payment/{code}', [CheckoutController::class, 'show'])->name('checkout.show');

    Route::get('/checkout/failed/{slug}', [CheckoutController::class, 'failed'])->name('checkout.failed');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ... route checkout sebelumnya

// Route untuk proses bayar (AJAX)
Route::post('/payment-process/{code}', [CheckoutController::class, 'pay'])->name('checkout.pay');

// Route Lihat Tiket Saya
Route::get('/my-tickets', [TicketController::class, 'index'])->name('tickets.index');
// Group Route Khusus Gatekeeper & Admin
// Syntax: middleware('role:admin,gatekeeper') artinya "Hanya Admin ATAU Gatekeeper"
// Perhatikan syntax-nya: RoleCheck::class . ':admin,gatekeeper'
// Titik (.) itu untuk menyambung nama class dengan parameternya
Route::middleware(['auth', RoleCheck::class . ':admin,gatekeeper'])->group(function () {

    // Route Scanner
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan/validate', [ScanController::class, 'validateQr'])->name('scan.validate');
});

// Lakukan hal yang sama untuk Group Admin di bawahnya
Route::middleware(['auth', RoleCheck::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::resource('events', AdminEventController::class);
});

require __DIR__ . '/auth.php';
