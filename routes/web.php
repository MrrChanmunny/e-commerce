<?php

use Illuminate\Support\Facades\Order;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\http\Controllers\CustomerController;
use App\http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('welcome');
//
// Route::get('/', function () {
//     return view('dashboard');
// });

route::get('/menu', function () {
    return view('layout-shop.menu');
});


Route::get('/dashboard', function () {
    $orders = \App\Models\Order::with('items')->orderBy('created_at', 'desc')->get();
    
    $totalOrders = $orders->count();
    $totalSales = $orders->sum('total');
    $totalItems = $orders->sum(function($order) {
        return $order->items->sum('qty');
    });
    
    return view('dashboard', [
        'orders' => $orders,
        'totalOrders' => $totalOrders,
        'totalSales' => $totalSales,
        'totalItems' => $totalItems
    ]);
})->middleware('auth')->name('dashboard');

Route::get('/allorder', function () {
    $orders = \App\Models\Order::with('items')->orderBy('created_at', 'desc')->get();
    
    $totalOrders = $orders->count();
    $totalSales = $orders->sum('total');
    $totalItems = $orders->sum(function($order) {
        return $order->items->sum('qty');
    });
    
    return view('allorder', [
        'orders' => $orders,
        'totalOrders' => $totalOrders,
        'totalSales' => $totalSales,
        'totalItems' => $totalItems
    ]);
})->middleware('auth')->name('allorder');

// Authentication routes (guest-only for login/register)
Route::get('/login', [AuthController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest')->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->middleware('guest')->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest')->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

route::get('/', [ProductController::class, 'interface'])->name('interface');


//Customer Routes
Route::get('/addcustomer', function () {
    return view('addcustomer');
})->name('addcustomer');
Route::post('/addcustomer', [CustomerController::class, 'store'])->name('customer');
Route::get('/showcustomer', [CustomerController::class, 'show'])->name('showcustomer');

Route::delete('/customer/{id}', [CustomerController::class, 'destroy'])->name('customer.destroy');

Route::get('/customer/{id}/edit', [CustomerController::class, 'edit'])->name('customer.edit');
Route::put('/customer/{id}', [CustomerController::class, 'update'])->name('customer.update');


//Product Routes

Route::resource('products', ProductController::class);


// Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// Route::get('/products/create', [ProductController::class, 'create'])->name('
// products.create');
// Route::post('/products', [ProductController::class, 'store'])->name('products.store');
// Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
// Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
// Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');





Route::get('/check-cart', function () {
    return view('check.check-view-cart'); // matches the file name
})->name('check.cart');

Route::get('/checkout', function () {
    return view('check.checkout');
});

Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');

Route::get('/thank-you', function () {
    return view('thank-you'); })->name('thank.you');