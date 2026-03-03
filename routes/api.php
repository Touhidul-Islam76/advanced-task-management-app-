<?php

use App\Http\Controllers\api\v1\auth\AuthController;
use App\Http\Controllers\api\v1\UserController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], function(){
    Route::group(['prefix' => 'auth'], function(){
        Route::post('register',[AuthController::class, 'register']);
        Route::post('login',[AuthController::class, 'login']);
        Route::post('forgetpass',[AuthController::class, 'forgetPassword']);
        Route::post('forgetpassverifyotp',[AuthController::class, 'forgetPasswordVerify']);
        Route::post('forgetpassreset',[AuthController::class, 'forgetPasswordReset']);
        Route::group(['middleware' => 'auth:sanctum'], function(){
            Route::get('user', [UserController::class, 'profile']);
            Route::put('user/update', [UserController::class, 'profileUpdate']);
            Route::post('user/logout', [UserController::class, 'profileLogOut']);
        });
        Route::group(['middleware' => 'auth:sanctum'], function(){
            Route::apiResource('tasks', TaskController::class);
        });
    });
});