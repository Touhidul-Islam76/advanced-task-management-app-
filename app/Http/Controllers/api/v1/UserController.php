<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest as RequestsProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Requests\ProfileUpdateRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function profile(Request $req){

        try{

            return $this->success(new UserResource($req->user()), "User Profile Retrieved", 200);

        }catch(\Exception $e){
            Log::error('User profile retrieve Error: ' . $e->getMessage());
            return $this->error();
        }

        
    }

    public function profileUpdate(RequestsProfileUpdateRequest $req){

    try{

        $user = $req->user();
    $user->update($req->validated());
    return $this->success(new UserResource($user), "Profile Updated Successfully", 200);

    }catch(\Exception $e){
        Log::error('User profile update Error: ' . $e->getMessage());
          return $this->error(['Something went wrong']);
    }

    }

    public function profileLogOut( Request $req){
        try{
                $user = $req->user()->tokens()->delete();
                return $this->success(null, 'User Logged out Successfully', 200);

        }catch(\Exception $e){
            Log::error('User profile log out Error: ' . $e->getMessage());
          return $this->error(['Something went wrong']);
        }

    }
}
