<?php

use App\Http\Controllers\api\v1\auth\AuthController;
use App\Http\Controllers\api\v1\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], function(){
    Route::group(['prefix' => 'auth'], function(){
        Route::post('register',[AuthController::class, 'register']);
        Route::post('login',[AuthController::class, 'login']);
        Route::group(['middleware' => 'auth:sanctum'], function(){
            Route::get('user', [UserController::class, 'profile']);
            Route::put('user/update', [UserController::class, 'profileUpdate']);
            Route::post('user/logout', [UserController::class, 'profileLogOut']);
        });
    });
});