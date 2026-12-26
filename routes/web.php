<?php

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\KampanyePromoController as AdminKampanyePromoController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ValidationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pembeli\AddressController;
use App\Http\Controllers\Pembeli\CartController;
use App\Http\Controllers\Pembeli\CheckoutController;
use App\Http\Controllers\Pembeli\KampanyePromoController;
use App\Http\Controllers\Pembeli\MenuController;
use App\Http\Controllers\Pembeli\PromoController;
use App\Http\Controllers\Pembeli\ReviewController;
use App\Http\Controllers\Penjual\DessertController;
use App\Http\Controllers\Penjual\NotificationController;
use App\Http\Controllers\Penjual\PenjualController;
use App\Http\Controllers\Penjual\PesananController;
use App\Http\Controllers\Penjual\PromoController as PenjualPromoController;
use App\Http\Controllers\Penjual\StoreProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Monolithic Views & Backward-Compatible Endpoints)
|--------------------------------------------------------------------------
*/

// Root Redirect to Login
Route::get('/', function () {
    return redirect('/login');
});

// Authentication (View & Endpoint)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login.html', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login.php', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// ROLE: ADMIN
// ==========================================
Route::prefix('admin')->group(function () {
    Route::get('/users', function (Request $request) {
        if ($request->has('delete_id')) {
            return app(UserController::class)->destroy($request);
        }

        return app(UserController::class)->index();
    })->name('admin.users');

    Route::get('/user_admin.php', function (Request $request) {
        if ($request->has('delete_id')) {
            return app(UserController::class)->destroy($request);
        }

        return app(UserController::class)->index();
    });

    Route::post('/users', [UserController::class, 'store']);
    Route::post('/user_admin.php', [UserController::class, 'store']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    Route::middleware('admin')->group(function () {
        Route::get('/validasi', function (Request $request) {
            if ($request->has('delete_id')) {
                return app(ValidationController::class)->destroy($request);
            }

            return app(ValidationController::class)->index($request);
        })->name('admin.validasi');

        Route::get('/validasi.php', function (Request $request) {
            if ($request->has('delete_id')) {
                return app(ValidationController::class)->destroy($request);
            }

            return app(ValidationController::class)->index($request);
        });

        Route::post('/validasi', [ValidationController::class, 'store']);
        Route::post('/validasi.php', [ValidationController::class, 'store']);
        Route::post('/validasi/approve-store', [ValidationController::class, 'approveStore'])
            ->name('admin.validasi.approve-store');
        Route::delete('/validasi/{id}', [ValidationController::class, 'destroy']);
    });

    Route::middleware('admin')->group(function () {
        Route::get('/promos', [AdminKampanyePromoController::class, 'index'])->name('admin.promos');
        Route::post('/promos', [AdminKampanyePromoController::class, 'store'])->name('admin.promos.store');
        Route::put('/promos/{kampanyePromo}', [AdminKampanyePromoController::class, 'update'])->name('admin.promos.update');
        Route::delete('/promos/{kampanyePromo}', [AdminKampanyePromoController::class, 'destroy'])->name('admin.promos.destroy');

        Route::get('/banners', [BannerController::class, 'index'])->name('admin.banners');
        Route::post('/banners', [BannerController::class, 'store'])->name('admin.banners.store');
        Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('admin.banners.update');
        Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('admin.banners.destroy');
    });

    // Admin APIs (Legacy endpoints compatibility)
    Route::middleware('api_key')->group(function () {
        Route::get('/user_api.php', [UserController::class, 'apiGet']);
        Route::post('/user_api.php', [UserController::class, 'apiLogin']);
    });

    Route::get('/validasi_api.php', [ValidationController::class, 'apiGet']);
    Route::post('/validasi_api.php', [ValidationController::class, 'apiStore']);
    Route::put('/validasi_api.php', [ValidationController::class, 'apiUpdate']);
    Route::delete('/validasi_api.php', [ValidationController::class, 'apiDestroy']);
});

// ==========================================
// ROLE: PENJUAL
// ==========================================
Route::prefix('penjual')->group(function () {
    // Frontend Dashboard
    Route::get('/', [PenjualController::class, 'index'])->name('penjual.index');
    Route::get('/index.html', [PenjualController::class, 'index']);

    Route::middleware('api_key')->group(function () {
        // Product management
        Route::get('/dessert_api.php', [DessertController::class, 'index']);
        Route::post('/dessert_api.php', [DessertController::class, 'store']);
        Route::put('/dessert_api.php', [DessertController::class, 'update']);
        Route::delete('/dessert_api.php', [DessertController::class, 'destroy']);

        // Incoming orders (delete is intentionally blocked)
        Route::get('/pesanan_api.php', [PesananController::class, 'index']);
        Route::post('/pesanan_api.php', [PesananController::class, 'store']);
        Route::put('/pesanan_api.php', [PesananController::class, 'update']);
        Route::delete('/pesanan_api.php', [PesananController::class, 'destroy']);

        // Admin validation notifications
        Route::get('/notifikasi_api.php', [NotificationController::class, 'apiGet']);
        Route::post('/notifikasi_api.php', [NotificationController::class, 'apiStore']);

        // Store promo management
        Route::get('/promo_api.php', [PenjualPromoController::class, 'index']);
        Route::post('/promo_api.php', [PenjualPromoController::class, 'store']);
        Route::put('/promo_api.php', [PenjualPromoController::class, 'update']);
        Route::delete('/promo_api.php', [PenjualPromoController::class, 'destroy']);

        // Store profile management
        Route::get('/profil_api.php', [StoreProfileController::class, 'index']);
        Route::post('/profil_api.php', [StoreProfileController::class, 'store']);
        Route::put('/profil_api.php', [StoreProfileController::class, 'update']);
        Route::delete('/profil_api.php', [StoreProfileController::class, 'destroy']);
    });
});

// ==========================================
// ROLE: PEMBELI
// ==========================================
Route::prefix('pembeli')->group(function () {
    // Frontend Views
    Route::get('/menu', [MenuController::class, 'index'])->name('pembeli.menu');
    Route::get('/menu.php', [MenuController::class, 'index']);
    Route::get('/promo', [PromoController::class, 'index'])->name('pembeli.promo');

    Route::get('/keranjang', [CartController::class, 'index'])->name('pembeli.keranjang');
    Route::get('/Keranjang.php', [CartController::class, 'index']);
    Route::get('/keranjang.php', [CartController::class, 'index']);

    Route::get('/ulasan', [ReviewController::class, 'index'])->name('pembeli.ulasan');
    Route::get('/ulasan.html', [ReviewController::class, 'index']);
    Route::get('/ulasan.php', [ReviewController::class, 'index']);

    Route::get('/pesanan', [CheckoutController::class, 'ordersPage'])->name('pembeli.pesanan');
    Route::get('/pesanan.php', [CheckoutController::class, 'ordersPage']);

    // Pembeli APIs (Legacy compatibility)
    Route::middleware('api_key')->group(function () {
        Route::match(['get', 'post'], '/produk_api.php', [MenuController::class, 'apiGetOrSearch']);
        Route::get('/promo_api.php', [PromoController::class, 'apiAvailable']);
        Route::get('/kampanye_promo_api.php', [KampanyePromoController::class, 'apiAvailable']);

        Route::get('/cart_api.php', [CartController::class, 'apiGet']);
        Route::post('/cart_api.php', [CartController::class, 'apiStore']);
        Route::put('/cart_api.php', [CartController::class, 'apiUpdate']);
        Route::delete('/cart_api.php', [CartController::class, 'apiDestroy']);

        Route::get('/alamat_api.php', [AddressController::class, 'apiGet']);
        Route::post('/alamat_api.php', [AddressController::class, 'apiStore']);
        Route::put('/alamat_api.php', [AddressController::class, 'apiUpdate']);
        Route::delete('/alamat_api.php', [AddressController::class, 'apiDestroy']);

        Route::post('/checkout_api.php', [CheckoutController::class, 'apiCheckout']);
        Route::get('/pesanan_api.php', [CheckoutController::class, 'apiOrders']);

        Route::get('/ulasan_api.php', [ReviewController::class, 'apiGet']);
        Route::post('/ulasan_api.php', [ReviewController::class, 'apiStore']);
        Route::put('/ulasan_api.php', [ReviewController::class, 'apiUpdate']);
        Route::delete('/ulasan_api.php', [ReviewController::class, 'apiDestroy']);
    });

});

// Buyer product detail and cart actions
Route::get('/produk/{id}', [MenuController::class, 'show'])->name('produk.detail');
Route::post('/keranjang', [CartController::class, 'apiStore'])->name('keranjang.store');

// ==========================================
// STORE PREVIEW (Penjual melihat etalase)
// ==========================================
Route::get('/toko/{idPenjual}', [MenuController::class, 'storefront'])->name('toko.preview');
Route::get('/penjual/toko/{idPenjual}', [MenuController::class, 'storefront']);
