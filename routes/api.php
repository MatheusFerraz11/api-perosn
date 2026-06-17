<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ProductController;

// Route::post('/persons', [App\Http\Controllers\PersonController::class, 'store']);
// Route::get('/persons', [App\Http\Controllers\PersonController::class, 'index']);
// Route::get('/persons/{id}', [App\Http\Controllers\PersonController::class, 'index']);
Route::post('/persons/bulk', [PersonController::class, 'storeMany']);
Route::delete('/persons/bulk', [PersonController::class, 'destroyMany']);

Route::resource('persons', PersonController::class);

//product//

Route::resource('products', ProductController::class);