<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ComputerController;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Controllers\PaymentController;


Route::get('/', function () {
    return view('auth/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('users', UserController::class);
Route::resource('computers', ComputerController::class);

// Test QR
Route::get('/test-qr', function () {
    return QrCode::size(200)->generate('Hello World');
});

// Halaman select PC (pakai model binding)
Route::get('/select-pc/{computer}', [ComputerController::class, 'select'])->name('computers.select');
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
Route::post('/payments/store', [PaymentController::class, 'store'])->name('payments.store');
Route::get('/payments/{computer}', [PaymentController::class, 'show'])->name('payments.show');

require __DIR__.'/auth.php';
