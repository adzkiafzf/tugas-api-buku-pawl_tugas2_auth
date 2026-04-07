<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//tugas2.6Import Controller yang dibutuhkan 
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;

//tugas 2.6Endpoint Public (Bisa diakses tanpa token)
Route::post('/register', [AuthController::class, 'register']); 
Route::post('/login', [AuthController::class, 'login']);
//tuga2.7
Route::middleware('auth:api')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);
    
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('/books', BookController::class);

});