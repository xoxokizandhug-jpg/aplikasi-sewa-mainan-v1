<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RentalPackageController;
use App\Http\Controllers\ToyController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Dashboard Routes & Features
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.user');
    })->name('dashboard');
    
    // Catalog & Rent
    Route::get('/rent', [ToyController::class, 'catalog'])->name('rent');
    Route::get('/catalog', [ToyController::class, 'catalog'])->name('catalog');
    Route::post('/rent/{toy}', [TransactionController::class, 'rent'])->name('rent.process');
    Route::get('/packages', [RentalPackageController::class, 'catalog'])->name('packages.catalog');
    Route::get('/history', [TransactionController::class, 'history'])->name('history');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/toy/{toy}', [CartController::class, 'addToy'])->name('cart.add.toy');
    Route::post('/cart/add/package/{package}', [CartController::class, 'addPackage'])->name('cart.add.package');
    Route::delete('/cart/item/{item}', [CartController::class, 'removeItem'])->name('cart.item.remove');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.admin');
    })->name('dashboard');

    // Categories Management
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Toys Management
    Route::get('/toys', [ToyController::class, 'index'])->name('toys');
    Route::get('/toys/create', [ToyController::class, 'create'])->name('toys.create');
    Route::post('/toys', [ToyController::class, 'store'])->name('toys.store');
    Route::get('/toys/{toy}/edit', [ToyController::class, 'edit'])->name('toys.edit');
    Route::put('/toys/{toy}', [ToyController::class, 'update'])->name('toys.update');
    Route::delete('/toys/{toy}', [ToyController::class, 'destroy'])->name('toys.destroy');

    // Rental Packages Management
    Route::get('/packages', [RentalPackageController::class, 'index'])->name('packages');
    Route::get('/packages/create', [RentalPackageController::class, 'create'])->name('packages.create');
    Route::post('/packages', [RentalPackageController::class, 'store'])->name('packages.store');
    Route::get('/packages/{package}/edit', [RentalPackageController::class, 'edit'])->name('packages.edit');
    Route::put('/packages/{package}', [RentalPackageController::class, 'update'])->name('packages.update');
    Route::delete('/packages/{package}', [RentalPackageController::class, 'destroy'])->name('packages.destroy');

    Route::get('/stock', function () { return "Halaman Kelola Stok"; })->name('stock');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions');
    Route::post('/transactions/{transaction}/return', [TransactionController::class, 'returnToy'])->name('transactions.return');
});

Route::middleware(['auth', 'role:super_admin'])->prefix('super-admin')->name('super_admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.super_admin');
    })->name('dashboard');

    // Feature Placeholders
    Route::get('/users', function () { return "Halaman Kelola User & Hak Akses"; })->name('users');
});
