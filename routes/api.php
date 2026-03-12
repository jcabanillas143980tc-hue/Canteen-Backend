<?php
    
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;  // ← ADD THIS LINE
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Menu (public read, admin write)
    Route::get('/menu',           [MenuController::class, 'index']);
    Route::get('/menu/{menuItem}',[MenuController::class, 'show']);
    Route::middleware('role:admin')->group(function () {
        Route::post('/menu',                          [MenuController::class, 'store']);
        Route::post('/menu/{menuItem}',               [MenuController::class, 'update']);
        Route::delete('/menu/{menuItem}',             [MenuController::class, 'destroy']);
        Route::patch('/menu/{menuItem}/toggle',       [MenuController::class, 'toggleAvailability']);
    });

    // Categories
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::middleware('role:admin')->group(function () {
        Route::post('/categories',             [CategoryController::class, 'store']);
        Route::put('/categories/{category}',   [CategoryController::class, 'update']);
        Route::delete('/categories/{category}',[CategoryController::class, 'destroy']);
    });

    // Orders
    Route::get('/orders',                 [OrderController::class, 'index']);
    Route::post('/orders',                [OrderController::class, 'store']);
    Route::get('/orders/{order}',         [OrderController::class, 'show']);
    Route::patch('/orders/{order}/status',[OrderController::class, 'updateStatus'])->middleware('role:admin,cashier');

    // Inventory (admin + cashier read, admin write)
    Route::get('/inventory',              [InventoryController::class, 'index'])->middleware('role:admin,cashier');
    Route::get('/inventory/{menuItem}/logs', [InventoryController::class, 'logs'])->middleware('role:admin');
    Route::middleware('role:admin')->group(function () {
        Route::patch('/inventory/{menuItem}/adjust', [InventoryController::class, 'adjust']);
        Route::post('/inventory/bulk-restock',       [InventoryController::class, 'bulkRestock']);
    });

    // Reports (admin only)
    Route::middleware('role:admin')->prefix('reports')->group(function () {
        Route::get('/summary',            [ReportController::class, 'summary']);
        Route::get('/daily-sales',        [ReportController::class, 'dailySales']);
        Route::get('/weekly-sales',       [ReportController::class, 'weeklySales']);
        Route::get('/top-items',          [ReportController::class, 'topItems']);
        Route::get('/category-breakdown', [ReportController::class, 'categoryBreakdown']);
    });

    // ↓↓↓ ADD THIS BLOCK HERE ↓↓↓
    // Users (admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/users',           [UserController::class, 'index']);
        Route::post('/users',          [UserController::class, 'store']);
        Route::patch('/users/{user}',  [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
    });

});  // ← end of auth:sanctum group