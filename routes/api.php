<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\CourierAppController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\PacketController;
use App\Http\Controllers\SellerAppController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\ApiAuthCourierMiddleware;
use App\Http\Middleware\ApiAuthSellerMiddleware;
use App\Http\Middleware\ApiAuthUserMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

Route::post('/users', [UserController::class, 'register']);

Route::post('/users/login', [UserController::class, 'login']);
Route::post('/couriers/login', [CourierAppController::class, 'login']);
Route::post('/sellers/login', [SellerAppController::class, 'login']);

Route::middleware(ApiAuthUserMiddleware::class)->group(function() {
    Route::get('/users/current', [UserController::class, 'get']);
    Route::patch('/users/current', [UserController::class, 'update']);
    Route::delete('/users/logout', [UserController::class, 'logout']);

    Route::post('/areas', [AreaController::class, 'create']);
    Route::get('/areas/{area_code}', [AreaController::class, 'get']);
    Route::put('/areas/{area_code}', [AreaController::class, 'update']);
    Route::get('/areas', [AreaController::class, 'search']);
    Route::delete('/areas/{area_code}', [AreaController::class, 'delete']);

    Route::post('/couriers', [CourierController::class, 'create']);
    Route::get('/couriers/{initial}', [CourierController::class, 'get']);
    Route::put('/couriers/{initial}', [CourierController::class, 'update']);
    Route::get('/couriers', [CourierController::class, 'search']);
    Route::delete('/couriers/{initial}', [CourierController::class, 'delete']);

    Route::post('/sellers', [SellerController::class, 'create']);
    Route::get('/sellers/{id}', [SellerController::class, 'get'])->where('id', '[0-9]+');
    Route::put('/sellers/{id}', [SellerController::class, 'update'])->where('id', '[0-9]+');
    Route::get('/sellers', [SellerController::class, 'search']);
    Route::delete('/sellers/{id}', [SellerController::class, 'delete'])->where('id', '[0-9]+');

    Route::get('/packets/{id}', [PacketController::class, 'get']);
    Route::put('/packets/{id}', [PacketController::class, 'update']);
    Route::get('/packets', [PacketController::class, 'search']);
    Route::patch('/packets/cancel', [PacketController::class, 'updateCancel']);
    Route::get('/packets/transaction/{initial}', [PacketController::class, 'getTransaction']);
    Route::patch('/packets/transaction', [PacketController::class, 'updateTransaction']);
    Route::delete('/packets/{id}', [PacketController::class, 'delete']);
});

Route::prefix('courier')->name('courier.')->middleware(ApiAuthCourierMiddleware::class)->group(function () {
    Route::post('/upload', [CourierAppController::class, 'upload']);
    Route::get('/packet/{id}', [PacketController::class, 'get']);
    Route::get('/pickup', [CourierAppController::class, 'getPickUp']);
    Route::get('/delivery', [CourierAppController::class, 'getDelivery']);
    Route::get('/delivered', [CourierAppController::class, 'getDelivered']);
    Route::get('/cancel', [CourierAppController::class, 'getCancel']);
    Route::patch('/delivery', [CourierAppController::class, 'updateDelivery']);
    Route::patch('/delivered', [CourierAppController::class, 'updateDelivered']);
    Route::get('/transaction/{initial}', [PacketController::class, 'getTransaction']);
    Route::delete('/logout', [CourierAppController::class, 'logout']);
    Route::post('/avatar', [CourierAppController::class, 'uploadTest']);
});

Route::prefix('seller')->name('seller.')->middleware(ApiAuthSellerMiddleware::class)->group(function () {
    Route::get('/packet/{id}', [PacketController::class, 'get']);
    Route::get('/pickup', [SellerAppController::class, 'getPickUp']);
    Route::get('/delivery', [SellerAppController::class, 'getDelivery']);
    Route::get('/delivered', [SellerAppController::class, 'getDelivered']);
    Route::get('/cancel', [SellerAppController::class, 'getCancel']);
    Route::delete('/logout', [SellerAppController::class, 'logout']);
});
