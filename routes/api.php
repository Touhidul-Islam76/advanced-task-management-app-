<?php

use App\Http\Controllers\api\v1\auth\AuthController;
use App\Http\Controllers\api\v1\UserController;
use App\Http\Controllers\groupController;
use App\Http\Controllers\GroupController as ControllersGroupController;
use App\Http\Controllers\GroupUserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskAssignController;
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
        Route::group(['middleware' => 'auth:sanctum'], function(){
            Route::apiResource('groups', ControllersGroupController::class);
        });
        Route::group(['middleware' => 'auth:sanctum'], function(){
            Route::post('groups/{group}/users', [GroupUserController::class, 'store']);
            Route::get('groups/{group}/users', [GroupUserController::class, 'index']);
            Route::delete('groups/{group}/users/{users}', [GroupUserController::class, 'destroy']);

            Route::post('tasks/{task}/assign', [TaskAssignController::class, 'store']);
            Route::get('tasks/{task}/assign', [TaskAssignController::class, 'index']);
        });
    });
});