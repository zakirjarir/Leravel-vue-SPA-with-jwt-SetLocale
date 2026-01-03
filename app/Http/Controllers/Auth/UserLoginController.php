<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class UserLoginController extends Controller
{
    public function appUserLogin(Request $request){
        try {

            $credentials = request(['email', 'password']);


            if (!$token = auth('api')->attempt($credentials)) {
                return returnData(6000, 'Invalid credentials', 'Invalid credentials');
            }

            return returnData(2000, [
                'access_token' => $token,
                'user' => auth('api')->user()
            ], 'Login Successful');
        } catch (\Throwable $e) {
            return returnData(6000, $e, 'Server Error', 'error');
        }
    }

    public function appUserLogout(){
        try {
            $user = auth('api')->user();

            if (!$user) {
                return returnData(6000, null, 'Token expired or invalid', 'unauthorized');
            }

            auth('api')->logout();

            return returnData(2000, 'Logged out successfully', 'Logged out successfully');
        } catch (\Throwable $e) {
            return returnData(6000, $e->getMessage(), 'Logout failed', 'error');
        }
    }


    public function getData()
    {
        if (!auth('api')->check()) {
            return returnData(4001, 'Unauthorized', 'Unauthorized', 'error');
        }

        return returnData(2000, auth('api')->user(), 'User Data Successful');
    }
}
