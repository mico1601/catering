<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Models\Menu;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\CheckoutController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('admin.dashboard');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', function () {
    $menus = Menu::all(); // Mengambil semua data dari tabel menus
    return view('welcome', compact('menus'));
});

Route::middleware(['auth'])->group(function () {
    Route::resource('admin/menus', MenuController::class);
    // Rute untuk menampilkan halaman checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

    // Rute untuk memproses data checkout (POST)
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

});

// Rute keranjang (Bebas akses tanpa login)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');

// Rute Checkout (WAJIB LOGIN)
Route::middleware(['auth'])->group(function () {
    // Pastikan ada ->name('checkout.index')
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
});
require __DIR__ . '/auth.php';


Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');