<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
 Route::get('users', [UserController::class,'index'])->name('api.v1.users.index');
 Route::post('users', [UserController::class,'store'])->name('api.v1.users.store');
 Route::get('users/{user}', [UserController::class,'show'])->name('api.v1.users.show');

  Route::get('carts', [CartController::class,'index'])->name('api.v1.carts.index');
 Route::post('carts', [CartController::class,'store'])->name('api.v1.carts.store');
 Route::get('carts/{cart}', [CartController::class,'show'])->name('api.v1.carts.show');

  Route::get('categories', [CategoryController::class,'index'])->name('api.v1.categories.index');
 Route::post('categories', [CategoryController::class,'store'])->name('api.v1.categories.store');
 Route::get('categories/{category}', [CategoryController::class,'show'])->name('api.v1.categories.show');

  Route::get('companies', [CompanyController::class,'index'])->name('api.v1.companies.index');
 Route::post('companies', [CompanyController::class,'store'])->name('api.v1.companies.store');
 Route::get('companies/{company}', [CompanyController::class,'show'])->name('api.v1.companies.show');

  Route::get('deliveries', [DeliveryController::class,'index'])->name('api.v1.deliveries.index');
 Route::post('deliveries', [DeliveryController::class,'store'])->name('api.v1.deliveries.store');
 Route::get('deliveries/{delivery}', [DeliveryController::class,'show'])->name('api.v1.deliveries.show');

  Route::get('orders', [OrderController::class,'index'])->name('api.v1.orders.index');
 Route::post('orders', [OrderController::class,'store'])->name('api.v1.orders.store');
 Route::get('orders/{order}', [OrderController::class,'show'])->name('api.v1.orders.show');

  Route::get('products', [ProductController::class,'index'])->name('api.v1.products.index');
 Route::post('products', [ProductController::class,'store'])->name('api.v1.products.store');
 Route::get('products/{product}', [ProductController::class,'show'])->name('api.v1.products.show');

  Route::get('roles', [RoleController::class,'index'])->name('api.v1.roles.index');
 Route::post('roles', [RoleController::class,'store'])->name('api.v1.roles.store');
 Route::get('roles/{role}', [RoleController::class,'show'])->name('api.v1.roles.show');

  Route::get('services', [ServiceController::class,'index'])->name('api.v1.services.index');
 Route::post('services', [ServiceController::class,'store'])->name('api.v1.services.store');
 Route::get('services/{service}', [ServiceController::class,'show'])->name('api.v1.services.show');

  Route::get('vehicles', [VehicleController::class,'index'])->name('api.v1.vehicles.index');
 Route::post('vehicles', [VehicleController::class,'store'])->name('api.v1.vehicles.store');
 Route::get('vehicles/{vehicle}', [VehicleController::class,'show'])->name('api.v1.vehicles.show');