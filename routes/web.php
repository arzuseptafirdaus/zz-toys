<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/', [ProductController::class, 'indexHome'])->name('home');
    Route::get('/products', [ProductController::class, 'indexProducts'])->name('products.index');
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');

    Route::get('/profile', function () {
        return view('website.pages.profile');
    })->name('profile');

    Route::get('/contact', function () {
        return view('website.pages.contact');
    })->name('contact');
});

// 4. Halaman Dashboard & CRUD (Wajib Login & Khusus Role: admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // AJAX CRUD & Export PDF Data Users
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/users/export-pdf', [AdminController::class, 'exportUsersPdf'])->name('users.export-pdf');

    // AJAX CRUD, Toggle & Export PDF Data Event
    Route::post('/events', [AdminController::class, 'storeEvent'])->name('events.store');
    Route::put('/events/{id}', [AdminController::class, 'updateEvent'])->name('events.update');
    Route::patch('/events/{id}/toggle', [AdminController::class, 'toggleEvent'])->name('events.toggle');
    Route::delete('/events/{id}', [AdminController::class, 'destroyEvent'])->name('events.destroy');
    Route::get('/events/export-pdf', [AdminController::class, 'exportEventsPdf'])->name('events.export-pdf');

    // AJAX CRUD & Export PDF Data Product
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('products.destroy');
    Route::get('/products/export-pdf', [AdminController::class, 'exportProductsPdf'])->name('products.export-pdf');
});