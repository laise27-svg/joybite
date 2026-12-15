<?php

// ==========================================
// ROLE: PENJUAL — Routes (web.php & api.php)
// ==========================================

// --- WEB ROUTES (Monolithic) ---

// Route::prefix('penjual')->group(function () {
//     Route::get('/', [PenjualController::class, 'index'])->name('penjual.index');
//     Route::get('/index.html', [PenjualController::class, 'index']);
//
//     Route::middleware('api_key')->group(function () {
//         Route::get('/dessert_api.php',    [DessertController::class, 'index']);
//         Route::post('/dessert_api.php',   [DessertController::class, 'store']);
//         Route::put('/dessert_api.php',    [DessertController::class, 'update']);
//         Route::delete('/dessert_api.php', [DessertController::class, 'destroy']);
//
//         Route::get('/pesanan_api.php',    [PesananController::class, 'index']);
//         Route::post('/pesanan_api.php',   [PesananController::class, 'store']);
//         Route::put('/pesanan_api.php',    [PesananController::class, 'update']);
//         Route::delete('/pesanan_api.php', [PesananController::class, 'destroy']);
//     });
// });

// --- API ROUTES (REST) ---

// Route::prefix('penjual')->middleware('api_key')->group(function () {
//     Route::get('/dessert',         [DessertController::class, 'index']);
//     Route::post('/dessert',        [DessertController::class, 'store']);
//     Route::put('/dessert',         [DessertController::class, 'update']);
//     Route::delete('/dessert/{id}', [DessertController::class, 'destroy']);
//
//     Route::get('/pesanan',         [PesananController::class, 'index']);
//     Route::post('/pesanan',        [PesananController::class, 'store']);
//     Route::put('/pesanan',         [PesananController::class, 'update']);
//     Route::delete('/pesanan/{id}', [PesananController::class, 'destroy']);
// });
