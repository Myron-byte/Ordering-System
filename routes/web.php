<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehiclesController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PaymentController;

// Dashboard route
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('home');

// Orders CRUD routes
Route::resource('orders', OrderController::class);

// Customers CRUD routes
Route::resource('customers', CustomerController::class);

// Vehicles CRUD routes
Route::resource('vehicles', VehiclesController::class);

// Offices CRUD routes
Route::resource('offices', OfficeController::class);

// Employees CRUD routes
Route::resource('employees', EmployeeController::class);

// Payments CRUD routes
Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
Route::get('/payments/{customerNumber}/{checkNumber}', [PaymentController::class, 'show'])->name('payments.show');
Route::get('/payments/{customerNumber}/{checkNumber}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
Route::put('/payments/{customerNumber}/{checkNumber}', [PaymentController::class, 'update'])->name('payments.update');
Route::delete('/payments/{customerNumber}/{checkNumber}', [PaymentController::class, 'destroy'])->name('payments.destroy');

// Products page - display all categories
Route::get('/products', [VehiclesController::class, 'products'])->name('products.index');

// Additional vehicle routes
Route::get('/vehicles/category/{productLine}', [VehiclesController::class, 'byCategory'])->name('vehicles.category');
Route::get('/vehicles/search', [VehiclesController::class, 'search'])->name('vehicles.search');