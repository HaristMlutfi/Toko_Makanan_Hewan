<?php
// ==========================================
// Nama  : Harist Muhammad Lutfi
// NIM   : 10121191
// ==========================================
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\InvoiceController;

// Route publik (user)
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// Route login & register
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route khusus admin (dashboard)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [ProductController::class, 'adminIndex'])->name('admin.dashboard'); // <-- Tambahkan ini
    Route::get('/products', [ProductController::class, 'adminIndex'])->name('admin.products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});

// Route Cart
// Tambah ke cart
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');

// Tambah 1 item
Route::post('/cart/increase/{id}', [CartController::class, 'increase'])->name('cart.increase');

// Kurangi 1 item
Route::post('/cart/decrease/{id}', [CartController::class, 'decrease'])->name('cart.decrease');

// Hapus semua jumlah produk
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.view');
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');

Route::get('/checkout', [InvoiceController::class, 'checkout'])->name('checkout');
Route::post('/invoice/store', [InvoiceController::class, 'store'])->name('invoice.store');
Route::get('/invoice/{id}', [InvoiceController::class, 'show'])->name('invoice.show');


