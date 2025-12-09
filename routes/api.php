<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductController;

Route::apiResource('products', ProductController::class);

Route::get('/test-api', function () {
    return ['message' => 'API ok'];
});