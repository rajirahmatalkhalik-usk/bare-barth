<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

// ==========================================
// ROUTE PUBLIC (Bisa diakses tanpa login)
// ==========================================

// Ganti bahasa (en = English, id = Bahasa Indonesia)
Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(array_key_exists($locale, \App\Http\Middleware\SetLocale::SUPPORTED), 404);
    session(['locale' => $locale]);
    return redirect()->back(fallback: route('home'));
})->name('lang.switch');

// Halaman Utama & Katalog
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');

// Detail Produk
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.detail');

// Halaman Statis
Route::get('/essences', function () { return view('essences'); })->name('essences');
Route::get('/ritual', function () { return view('ritual'); })->name('ritual');
Route::get('/origin', function () { return view('origin'); })->name('origin');
Route::get('/journal', function () { return view('journal'); })->name('journal');
Route::get('/journal/{id}', function ($id) { return view('journal-article', ['id' => $id]); })->name('journal.article');

// API Routes (AJAX)
Route::get('/api/products/{id}/reviews', function ($id) {
    $reviews = \App\Models\Review::with('user')->where('product_id', $id)->latest()->get();
    return response()->json([
        'average' => $reviews->avg('rating') ?? 0,
        'total' => $reviews->count(),
        'reviews' => $reviews->map(function($r) {
            return ['name' => $r->user->name ?? __('Anonymous'), 'rating' => $r->rating, 'comment' => $r->comment, 'date' => $r->created_at->translatedFormat('d M Y')];
        })
    ]);
});

Route::get('/api/products/{id}', function ($id) {
    return response()->json(\App\Models\Product::findOrFail($id));
});

// Webhook Midtrans (Callback)
Route::post('/midtrans/callback', [MidtransController::class, 'callback'])->name('midtrans.callback');

// ==========================================
// ROUTE AUTH (Login, Register, Logout)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// ROUTE USER (Wajib Login)
// ==========================================
Route::middleware(['auth'])->group(function () {

    // Keranjang milik akun
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/sync', [CartController::class, 'sync'])->name('cart.sync');

    // Profil & Pesanan
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/my-orders', [ProfileController::class, 'orders'])->name('user.orders');
    Route::get('/my-orders/{id}', [ProfileController::class, 'orderDetail'])->name('user.order.detail');
    Route::post('/my-orders/{id}/complete', [ProfileController::class, 'completeOrder'])->name('user.order.complete');
    Route::post('/my-orders/{id}/cancel', [ProfileController::class, 'cancelOrder'])->name('user.order.cancel');
    Route::post('/my-orders/{id}/upload-proof', [CheckoutController::class, 'uploadProof'])->name('user.order.upload-proof');

    // Review
    Route::post('/review/{product_id}', [ReviewController::class, 'store'])->name('review.store');

    // --- CHECKOUT ROUTES ---
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::get('/checkout/direct/{id}', [CheckoutController::class, 'directCheckout'])->name('checkout.direct');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/quote', [CheckoutController::class, 'quote'])->name('checkout.quote');
    Route::get('/checkout/payment/{id}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::get('/checkout/success/{id}', [CheckoutController::class, 'success'])->name('checkout.success');

    // --- FAVORITES ROUTES ---
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
});

// ==========================================
// ROUTE ADMIN (Wajib Login + Role Admin)
// ==========================================
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Laporan
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');

    // Manajemen Pesanan
    Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/admin/orders/{id}', [AdminController::class, 'showOrder'])->name('admin.orders.show');
    Route::post('/admin/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
    Route::delete('/admin/orders/{id}/delete', [AdminController::class, 'destroyOrder'])->name('admin.orders.destroy');

    // Manajemen Pengguna
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/admin/users/{id}/delete', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');

    // Manajemen Produk
    Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/admin/vouchers', [AdminController::class, 'vouchers'])->name('admin.vouchers');
    Route::post('/admin/vouchers', [AdminController::class, 'storeVoucher'])->name('admin.vouchers.store');
    Route::post('/admin/vouchers/{id}/toggle', [AdminController::class, 'toggleVoucher'])->name('admin.vouchers.toggle');
    Route::delete('/admin/vouchers/{id}', [AdminController::class, 'destroyVoucher'])->name('admin.vouchers.destroy');
    Route::get('/admin/product/create', [AdminController::class, 'create'])->name('admin.product.create');
    Route::post('/admin/product/store', [AdminController::class, 'store'])->name('admin.product.store');
    Route::get('/admin/product/{id}/edit', [AdminController::class, 'edit'])->name('admin.product.edit');
    Route::post('/admin/product/{id}/update', [AdminController::class, 'update'])->name('admin.product.update');
    Route::delete('/admin/product/{id}/delete', [AdminController::class, 'destroy'])->name('admin.product.destroy');
});
