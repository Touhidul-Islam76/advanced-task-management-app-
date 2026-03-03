<?php

namespace App\Http\Controllers\api\v1\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\api\v1\auth\ForgetPassVerifyOtpReq;
use App\Http\Requests\api\v1\auth\ForgotPassReq;
use App\Http\Requests\api\v1\auth\LoginRequest;
use App\Http\Requests\api\v1\auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;


class AuthController extends Controller
{
    public function register(RegisterRequest $req)
    {

        try {

            $data = $req->validated();
            if($req->hasFile('profile_img')){

            $path = $req->file('profile_img')->store('profile_images', 'public');
            $data['profile_img'] = $path;

            }

            $user = User::create($data);
            return $this->success(new UserResource($user), "Registration Successful", 201);
        } catch (\Exception $e) {
            Log::error('Registration Error: ' . $e->getMessage());
            return $this->error();
        }
    }

    public function login(LoginRequest $req)
    {

        try {

            $user = User::whereEmail($req->email)->first();
            if (!Hash::check($req->password, $user->password)) {
                return $this->error(['Invalid Credentials'], 401);
            }

            $authToken = $user->createToken('authToken')->plainTextToken;
            $data = [
                'user' => new UserResource($user),
                'token' => $authToken
            ];

            return $this->success($data, "Login Successful", 200);
        } catch (\Exception $e) {
            Log::error('Login Error: ' . $e->getMessage());
            return $this->error();
        }
    }

    public function forgetPassword(ForgotPassReq $req)
    {

        try {

            $otp = mt_rand(1000, 9999);
            PasswordResetOtp::updateOrCreate([
                'email' => $req->email
            ], [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(10)
            ]);
            Mail::raw("Your OTP for password reset is: $otp", function ($message) use ($req) {
                $message->to($req->email)
                    ->subject('Password Reset OTP');
            });
            return $this->success(null, "OTP sent to email", 200);

        } catch (\Exception $e) {
            Log::error('Forget Password Error: ' . $e->getMessage());
            return $this->error();
        }
    }

    public function forgetPasswordVerify(ForgetPassVerifyOtpReq $req) {
        try{

            $record = PasswordResetOtp::whereEmail($req->email)->first();
            if (!$record || $record->otp != $req->otp || Carbon::now()->greaterThan($record->expires_at)) {
                return $this->error(['Invalid or expired OTP'], 400);
            }
            return $this->success(null, "OTP verified", 200);

        }catch(\Exception $e){
            Log::error('Forget Password verify Error: ' . $e->getMessage());
            return $this->error();
        }
    }


    public function forgetPasswordReset(ForgetPassVerifyOtpReq $req) {
        try{

            $record = PasswordResetOtp::whereEmail($req->email)->first();
            if (!$record || $record->otp != $req->otp || Carbon::now()->greaterThan($record->expires_at)) {
                return $this->error(['Invalid or expired OTP'], 400);
            }
            $user = User::whereEmail($req->email)->first();
            $user->password = Hash::make($req->password);
            $user->save();
            $record->delete();

            return $this->success(null, "Password reset successful", 200);
        }catch(\Exception $e){
            Log::error('Forget Password verify Error: ' . $e->getMessage());
            return $this->error();
        }
    }
}
