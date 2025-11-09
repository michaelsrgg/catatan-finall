<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

// Grup route untuk autentikasi
Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});

// Grup route utama aplikasi (harus login)
Route::prefix('app')->middleware('check.auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('app.home');

    // 🔹 ROUTE TODO
    Route::get('/todo', [TodoController::class, 'index'])->name('app.todo.index');
    Route::post('/todo', [TodoController::class, 'store'])->name('app.todo.store');
    Route::get('/todo/{id}/edit', [TodoController::class, 'edit'])->name('app.todo.edit');
    Route::put('/todo/{id}', [TodoController::class, 'update'])->name('app.todo.update');
    Route::delete('/todo/{id}', [TodoController::class, 'destroy'])->name('app.todo.destroy');

    // 🔹 ROUTE TRANSAKSI
    Route::view('/transactions', 'transactions-page')->name('app.transactions');
});

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('auth.login');
});
