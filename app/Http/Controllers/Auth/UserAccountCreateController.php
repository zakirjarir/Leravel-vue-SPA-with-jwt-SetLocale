<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\AppUserOtpSentMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class UserAccountCreateController extends Controller
{
    public function sendOtp(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'email' => 'required|email',
            'purpose' => 'required|in:login,registration,password_reset,verification'
        ]);

        if ($validate->fails()) {
            return returnData(4000, '', $validate->errors()->first());
        }

        // For registration, check if email is NOT already registered
        if ($request->input('purpose') === 'registration') {
            $existingUser = User::where('email', $request->input('email'))->first();

            if ($existingUser) {
                return returnData(4000, '', __('auth.email_already_registered'));
            }

            // Generate 6-digit OTP for new user registration
            $otp = random_int(100000, 999999);

            // Store OTP in cache with email as identifier
            Cache::put('otp_registration_' . $request->email, [
                'otp' => $otp,
                'attempts' => 0,
                'purpose' => 'registration'
            ], now()->addMinutes(5));

            // Send OTP email
            $tempUser = (object) [
                'email' => $request->email,
                'name' => explode('@', $request->email)[0]
            ];

            try {
                Mail::to($request->email)
                    ->send(new AppUserOtpSentMail($tempUser, $otp, '5 minutes', $request->purpose));

                return returnData(2000, [
                    'expires_in' => 300
                ], __('otp.otp_sent_success'));

            } catch (\Exception $e) {
                return returnData(5000, '', __('otp.otp_sent_failed'));
            }
        }

        // For other purposes (login, password_reset, verification)
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return returnData(4001, '', __('auth.user_not_found'));
        }

        // Generate 6-digit OTP
        $otp = random_int(100000, 999999);

        // Store OTP in cache with user ID
        Cache::put('otp_' . $user->id . '_' . $request->purpose, [
            'otp' => $otp,
            'attempts' => 0
        ], now()->addMinutes(10));

        try {
            // Send OTP email
            Mail::to($user->email)
                ->send(new AppUserOtpSentMail($user, $otp, '10 minutes', $request->purpose));

            return returnData(2000, [
                'expires_in' => 600
            ], __('otp.otp_sent_success'));

        } catch (\Exception $e) {
            return returnData(5000, '', __('otp.otp_sent_failed'));
        }
    }

    public function verifyOtp(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'purpose' => 'required|in:login,registration,password_reset,verification'
        ]);

        if ($validate->fails()) {
            return returnData(4000, '', $validate->errors()->first());
        }

        // For registration verification
        if ($request->purpose === 'registration') {
            $cacheKey = 'otp_registration_' . $request->email;
            $cachedOtp = Cache::get($cacheKey);

            if (!$cachedOtp) {
                return returnData(4010, '', __('otp.otp_expired'));
            }

            // Check if attempts exceeded
            if ($cachedOtp['attempts'] >= 3) {
                Cache::forget($cacheKey);
                return returnData(4000, '', __('otp.otp_max_attempts'));
            }

            // Increment attempts
            $cachedOtp['attempts']++;
            Cache::put($cacheKey, $cachedOtp, now()->addMinutes(10));

            // Verify OTP
            if ($cachedOtp['otp'] != $request->otp) {
                $attemptsRemaining = 3 - $cachedOtp['attempts'];
                return returnData(4000, [
                    'attempts_remaining' => $attemptsRemaining
                ], __('otp.otp_invalid'));
            }

            // OTP verified successfully
            Cache::put('verified_email_' . $request->email, [
                'verified_at' => now(),
                'purpose' => 'registration'
            ], now()->addMinutes(5));

            // Clear OTP cache
            Cache::forget($cacheKey);

            return returnData(2000, '', __('otp.email_verified_success'));
        }

        // For other purposes (login, password_reset, verification)
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return returnData(4001, '', __('auth.user_not_found'));
        }

        $cacheKey = 'otp_' . $user->id . '_' . $request->purpose;
        $cachedOtp = Cache::get($cacheKey);

        if (!$cachedOtp) {
            return returnData(4010, '', __('otp.otp_expired'));
        }

        // Check if attempts exceeded
        if ($cachedOtp['attempts'] >= 3) {
            Cache::forget($cacheKey);
            return returnData(4029, '', __('otp.otp_max_attempts'));
        }

        // Increment attempts
        $cachedOtp['attempts']++;
        Cache::put($cacheKey, $cachedOtp, now()->addMinutes(10));

        // Verify OTP
        if ($cachedOtp['otp'] != $request->otp) {
            $attemptsRemaining = 3 - $cachedOtp['attempts'];
            return returnData(4029, [
                'attempts_remaining' => $attemptsRemaining
            ], __('otp.otp_invalid'));
        }

        // OTP verified successfully
        $token = null;
        $additionalData = [];

        if ($request->purpose === 'login') {
            $token = $user->createToken('auth_token')->plainTextToken;
            $additionalData['token'] = $token;
            $additionalData['token_type'] = 'Bearer';
        } elseif ($request->purpose === 'password_reset') {
            Cache::put('password_reset_verified_' . $user->id, true, now()->addMinutes(10));
            $additionalData['password_reset_verified'] = true;
        }

        // Clear OTP cache
        Cache::forget($cacheKey);

        return returnData(2000, $additionalData, __('otp.otp_verified_success'));
    }

    public function setPassword(Request $request)
    {
        try {
            $validate = Validator::make($request->all(), [
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'confirm_password' => 'required|same:password',
            ]);

            if ($validate->fails()) {
                $errors = $validate->errors();

                if ($errors->has('email') && strpos($errors->first('email'), 'taken') !== false) {
                    return returnData(4001, '', __('auth.email_already_registered'));
                }

                return returnData(4000, '', __('messages.validation_failed'));
            }

            // Check if email is verified for registration
            $cacheKey = 'verified_email_' . $request->email;
            $verifiedEmail = Cache::get($cacheKey);

            if (!$verifiedEmail || $verifiedEmail['purpose'] !== 'registration') {
                return returnData(4001, '', __('auth.email_verification_required'));
            }

            $email = $request->input('email');
            $password = $request->input('password');

            // Create new user
            $newUser = User::create([
                'email' => $email,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'name' => explode('@', $email)[0]
            ]);

            // Clear verification cache
            Cache::forget($cacheKey);

            // Generate token for immediate login
            $token = $newUser->createToken('auth_token')->plainTextToken;

            return returnData(2000, [
                'user_id' => $newUser->id,
                'email' => $newUser->email,
                'name' => $newUser->name,
                'access_token' => $token,
                'token_type' => 'Bearer',
                'is_new' => true
            ], __('auth.registration_success'));

        } catch (\Exception $e) {
            return returnData(5000, '', __('auth.registration_failed'));
        }
    }
}
