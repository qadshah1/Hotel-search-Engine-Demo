<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/search', [SearchController::class, 'search'])->name('api.search');

Route::get('/inventory', [AdminController::class, 'getInventory']);
Route::post('/inventory/update', [AdminController::class, 'updateInventory']);

// APIs
Route::get('/discounts/long-stay', [AdminController::class, 'getLongStayDiscounts']);
Route::get('/discounts/last-minute', [AdminController::class, 'getLastMinuteDiscounts']);

Route::post('/discounts/long-stay/update', [AdminController::class, 'updateLongStayDiscount']);
Route::post('/discounts/last-minute/update', [AdminController::class, 'updateLastMinuteDiscount']);
