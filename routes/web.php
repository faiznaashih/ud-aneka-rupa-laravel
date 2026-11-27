<?php

use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// ------------------ Halaman Pengunjung (publik, tanpa login) ------------------
Route::get('/', [ProductController::class, 'home'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');

// Keranjang
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{product}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout & Pesanan
// throttle membatasi jumlah pengiriman form per menit dari satu alamat IP,
// sebagai pencegahan pesanan palsu dan percobaan tebak kode pesanan.
Route::get('/checkout', [OrderController::class, 'create'])->middleware([\App\Http\Middleware\AuthenticateCustomer::class, \App\Http\Middleware\EnsureCustomerProfile::class])->name('orders.create');
Route::post('/checkout', [OrderController::class, 'store'])
    ->middleware([\App\Http\Middleware\AuthenticateCustomer::class, \App\Http\Middleware\EnsureCustomerProfile::class, 'throttle:5,1'])
    ->name('orders.store');

Route::match(['get', 'post'], '/cek-status', fn () => redirect()->route('customer.orders.index'))->name('orders.cek-status');

// ------------------ Halaman Admin (wajib login) ------------------
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/produk', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/produk/tambah', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/produk', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/produk/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/produk/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/pesanan/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/pesanan/{order}/bukti', [\App\Http\Controllers\Admin\PaymentController::class, 'showProof'])->name('orders.proof');
    Route::patch('/pesanan/{order}/pembayaran', [\App\Http\Controllers\Admin\PaymentController::class, 'verify'])->name('orders.verify-payment');

    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');
});


Route::get('/masuk', [\App\Http\Controllers\Customer\CustomerSessionController::class, 'create'])->name('customer.login');
Route::post('/masuk', [\App\Http\Controllers\Customer\CustomerSessionController::class, 'store'])->middleware('throttle:10,1')->name('customer.login.store');
Route::get('/daftar', [\App\Http\Controllers\Customer\RegisteredCustomerController::class, 'create'])->name('customer.register');
Route::post('/daftar', [\App\Http\Controllers\Customer\RegisteredCustomerController::class, 'store'])->middleware('throttle:5,1')->name('customer.register.store');
Route::get('/masuk/google',[\App\Http\Controllers\Customer\GoogleAuthController::class,'redirect'])->middleware('throttle:20,1')->name('customer.login.google');
Route::get('/masuk/google/callback',[\App\Http\Controllers\Customer\GoogleAuthController::class,'callback'])->middleware('throttle:20,1')->name('customer.login.google.callback');
Route::middleware(\App\Http\Middleware\AuthenticateCustomer::class)->group(function () {
 Route::get('/lengkapi-profil', [\App\Http\Controllers\Customer\ProfileCompletionController::class, 'edit'])->name('customer.profil.lengkapi');
 Route::post('/lengkapi-profil', [\App\Http\Controllers\Customer\ProfileCompletionController::class, 'update'])->middleware('throttle:10,1')->name('customer.profil.simpan');
 Route::get('/pesanan-saya/{order:order_code}/invoice', [\App\Http\Controllers\Customer\InvoiceController::class, 'download'])->middleware('throttle:15,1')->name('customer.orders.invoice');
 Route::post('/keluar' ,[\App\Http\Controllers\Customer\CustomerSessionController::class,'destroy'])->name('customer.logout');
 Route::get('/pesanan-saya',[\App\Http\Controllers\Customer\AccountOrderController::class,'index'])->name('customer.orders.index');
 Route::get('/pesanan-saya/{order:order_code}',[\App\Http\Controllers\Customer\AccountOrderController::class,'show'])->name('customer.orders.show');
 Route::post('/pesanan-saya/{order:order_code}/bukti',[\App\Http\Controllers\Customer\PaymentProofController::class,'store'])->middleware('throttle:10,1')->name('customer.orders.proof.store');
 Route::get('/pesanan-saya/{order:order_code}/bukti',[\App\Http\Controllers\Customer\PaymentProofController::class,'show'])->name('customer.orders.proof.show');
});
require __DIR__.'/auth.php';
