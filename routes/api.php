<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SupplierController;


use App\Http\Controllers\ChatController;



use App\Http\Controllers\ProductController;


Route::get('/test', [ClientController::class, 'test']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login/google', [AuthController::class, 'loginGoogle']);
Route::group(['middleware' => ['system.user']], function () {
    // Thông tin tài khoản
    Route::get('/user-system', [AuthController::class, 'userSystem']);
    // Inventory
    Route::get('/inventories/products', [InventoryController::class, 'getProducts'])
        ->middleware('permission:product.view,1');
    // Location
    Route::get('/location', [LocationController::class, 'getLocation']);
    Route::post('/store/location', [LocationController::class, 'storeLocation']);
    Route::post('/province/search', [LocationController::class, 'searchProvince']);
    Route::post('/ward/search', [LocationController::class, 'searchWard']);


    // Supplier
    Route::post('/store/supplier-groups', [SupplierController::class, 'storeSupplierGroup']);
    Route::get('/supplier', [SupplierController::class, 'getSupplier']);
    Route::post('/store/supplier', [SupplierController::class, 'storeSupplier']);
    Route::put('/update/supplier/{id}', [SupplierController::class, 'updateSupplier']);
    Route::delete('/delete/supplier/{id}', [SupplierController::class, 'deleteSupplier']);
    Route::put('/suppliers/{id}/restore', [SupplierController::class, 'restoreSupplier']);
    Route::post('/supplier/status/{id}', [SupplierController::class, 'changeStatusSupplier']);

    // Product
    Route::get('/product-category', [ProductController::class, 'getCategory']);
    Route::post('/product-category-store', [ProductController::class, 'storeCategory']);
    Route::get('/products', [ProductController::class, 'getProduct']) ->middleware('permission:product.view,1');
    Route::post('/store-products', [ProductController::class, 'store'])->middleware('permission:product.view,1');
    Route::get('/brand', [ProductController::class, 'getBrand']);
    Route::post('/store-brand', [ProductController::class, 'storeBrand']);
    Route::post('/store/price', [ProductController::class, 'storePriceList']);
    Route::post('/store-combo', [ProductController::class, 'storeComBo']);
    Route::post('/price/{id}/products/all', [ProductController::class, 'allProduct']);


    // Chat nhân viên
    Route::get('/chat/rooms', [ChatController::class, 'getStaffRooms']);
    Route::post('/chat/room/sent-message', [ChatController::class, 'sentMessage']);
    Route::post('/chat/room/history-message', [ChatController::class, 'historyMessage']);

});
Route::post('/client/login', [AuthController::class, 'Clientlogin']);
Route::group(['prefix' => '/client', 'middleware' => 'clientMiddleware'], function () {
    // Route::get('/room/{id}', [ChatController::class, 'getRoom']);    // client nhắn client
    Route::get('/room/support', [ChatController::class, 'getSupportRoom']);
    Route::post('/room/sent-message', [ChatController::class, 'sentMessage']);
    Route::post('/room/history-message', [ChatController::class, 'historyMessage']);

});

    Route::post('/chat-public', [AuthController::class, 'chatPublic']);

// Tạp hóa
// ->middleware('permission:product.view,1');

// Nhà hàng
// ->middleware('permission:product.view,2');



    




