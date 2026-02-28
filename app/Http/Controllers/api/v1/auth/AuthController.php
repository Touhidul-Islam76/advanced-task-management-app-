<?php

namespace App\Http\Controllers\api\v1\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\api\v1\auth\LoginRequest;
use App\Http\Requests\api\v1\auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register( RegisterRequest $req ){

    try{

        $user = User::create($req->validated());
        return $this->success(new UserResource($user), "Registration Successful", 201);

    }catch(\Exception $e){
        Log::error('Registration Error: ' . $e->getMessage());
        return $this->error();
    }
}

    public function login(LoginRequest $req){

    try{

    $user = User::whereEmail($req->email)->first();
    if(!Hash::check($req->password, $user->password)){
        return $this->error(['Invalid Credentials'], 401);

    }

    $authToken = $user->createToken('authToken')->plainTextToken;
    $data = [
        'user' => new UserResource($user),
        'token' => $authToken
    ];

    return $this->success($data, "Login Successful", 200);

    }catch(\Exception $e){
        Log::error('Login Error: ' . $e->getMessage());
        return $this->error();
    }

    }

}
