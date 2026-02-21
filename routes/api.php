<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BukuController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\ProductsController;


Route::apiResource('users', UserApiController::class);
Route::apiResource('bukus', BukuController::class);
Route::apiResource('products', ProductsController::class);

?>