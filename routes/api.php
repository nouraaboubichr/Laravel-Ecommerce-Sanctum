<?php
use App\Http\Controllers\Api\{AuthController,ProductController,CategoryController,ClientController,OrderController};
use App\Models\Product;
use Illuminate\Support\Facades\Route;
Route::prefix('auth')->group(function(){
 Route::middleware('throttle:auth')->group(function(){
  Route::post('register',[AuthController::class,'register']);
  Route::post('login',[AuthController::class,'login']);
 });
 Route::middleware('auth:sanctum')->group(function(){
  Route::get('me',[AuthController::class,'me']);
  Route::post('logout',[AuthController::class,'logout']);
 });
});
Route::apiResource('products',ProductController::class)->only(['index','show']);
Route::apiResource('categories',CategoryController::class)->only(['index','show']);
Route::middleware('auth:sanctum')->group(function(){
 Route::post('products',[ProductController::class,'store'])->middleware('can:create,'.Product::class);
 Route::match(['put','patch'],'products/{product}',[ProductController::class,'update'])->middleware('can:update,product');
 Route::delete('products/{product}',[ProductController::class,'destroy'])->middleware('can:delete,product');
 Route::get('clients/{client}',[ClientController::class,'show'])->middleware('can:view-client,client');
 Route::middleware(['can:admin-only','abilities:product:write'])->group(function(){
  Route::apiResource('categories',CategoryController::class)->only(['store','update','destroy']);
  Route::apiResource('clients',ClientController::class)->except(['show']);
 });
 Route::apiResource('orders',OrderController::class)->only(['index','store','show','update']);
});
