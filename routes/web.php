<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehiclesController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PaymentController;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\DB;

$dashboardData = function () {
    $totalOrders = Order::count();
    $pendingOrders = Order::where('status', 'Pending')->count();
    $totalProducts = Product::count();
    $totalUsers = User::count();
    $recentOrders = Order::with('customer')
        ->orderByDesc('orderDate')
        ->orderByDesc('orderNumber')
        ->limit(10)
        ->get();

    // Order status counts for pie chart
    $orderStatusCounts = Order::select('status', DB::raw('count(*) as total'))
        ->groupBy('status')
        ->get()
        ->pluck('total', 'status')
        ->toArray();

    // Vehicle purchases by product line (fallback: count of order lines per productLine)
    $vehiclePurchases = OrderDetail::select('products.productLine', DB::raw('COUNT(*) as total'))
        ->join('products', 'orderdetails.productCode', '=', 'products.productCode')
        ->groupBy('products.productLine')
        ->orderByDesc('total')
        ->get();

    $vehicleLabels = $vehiclePurchases->pluck('productLine')->map(fn($v) => $v ?? 'Uncategorized')->toArray();
    $vehicleSeries = $vehiclePurchases->pluck('total')->map(fn($v) => (int) $v)->toArray();

    // Top and lowest stocked products
    // Compute top and low products per productLine
    $productsByLine = Product::select('productLine', 'productName', 'productCode', 'quantityInStock')
        ->orderBy('productLine')
        ->get()
        ->groupBy('productLine');

    $stockByLine = $productsByLine->map(function ($items, $line) {
        $top = $items->sortByDesc('quantityInStock')->first();
        $low = $items->sortBy('quantityInStock')->first();

        return [
            'productLine' => $line ?? 'Uncategorized',
            'top' => $top,
            'low' => $low,
        ];
    })->values()->toArray();

    return view('dashboard', compact(
        'totalOrders',
        'pendingOrders',
        'totalProducts',
        'totalUsers',
        'recentOrders',
        'orderStatusCounts',
        'vehicleLabels',
        'vehicleSeries',
        'stockByLine'
    ));
};

Route::get('/login', 'App\Http\Controllers\AuthController@create')->middleware('guest')->name('login');
Route::post('/login', 'App\Http\Controllers\AuthController@store')->middleware('guest')->name('login.store');
Route::get('/register', 'App\Http\Controllers\AuthController@register')->middleware('guest')->name('register');
Route::post('/register', 'App\Http\Controllers\AuthController@registerStore')->middleware('guest')->name('register.store');

Route::middleware('auth')->group(function () use ($dashboardData) {
    Route::get('/', $dashboardData)->name('dashboard');
    Route::get('/dashboard', $dashboardData)->name('home');

    Route::post('/logout', 'App\Http\Controllers\AuthController@destroy')->name('logout');

    Route::resource('orders', OrderController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('vehicles', VehiclesController::class);
    Route::resource('offices', OfficeController::class);
    Route::resource('employees', EmployeeController::class);

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{customerNumber}/{checkNumber}', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('/payments/{customerNumber}/{checkNumber}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{customerNumber}/{checkNumber}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{customerNumber}/{checkNumber}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    Route::get('/products', [VehiclesController::class, 'products'])->name('products.index');

    Route::get('/vehicles/category/{productLine}', [VehiclesController::class, 'byCategory'])->name('vehicles.category');
    Route::get('/vehicles/search', [VehiclesController::class, 'search'])->name('vehicles.search');
});