<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\VerifyOtpRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\AuthServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function Register(RegisterRequest $request, AuthServices $authService)
    {
        $result = $authService->register($request->validated());

        return response()->json([
            'message' =>__('app.otp_sent'),
            'email'   => $result['email'],
        ], 200);
    }

    public function login(LoginRequest $request)
    {
        $loginInput = $request->input('login');
        $fieldType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $credentials = [
            $fieldType => $loginInput,
            'password' => $request->input('password'),
        ];

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' =>__('auth.failed') // Invalid credentials
            ], 401);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            return response()->json([
                'message' =>__('app.account_disabled')
            ], 403);
        }

        /** @var \App\Models\User $user */
        $token = $user->createToken('auth_Token')->plainTextToken;

        return response()->json([
            'message' =>__('app.logged_in_successfully'),
            'user'    => new UserResource($user),
            'token'   => $token
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => __('app.logged_out_successfully')
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'data' => new UserResource($request->user())
        ]);
    }



    public function saveFcmToken(Request $request)
{
    $request->validate(['fcm_token' => 'required|string']);
    $request->user()->update(['fcm_token' => $request->fcm_token]);
    return response()->json(['message' => 'FCM token saved successfully']);
}



    public function forgotPassword(Request $request, AuthServices $authService)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        // استدعاء نفس دالة sendOtp الموجودة عندك مباشرة!
        $authService->sendOtp($request->email);

        return response()->json([
            'status'  => true,
            'message' => __('app.otp_sent'),
            'email'   => $request->email,
        ], 200);
    }

    public function verify(VerifyOtpRequest $request, AuthServices $authService)
    {
        try {
            $data = $authService->verifyOtp(
                $request->email,
                $request->code
            );

            // إذا كان التحقق لنسيت كلمة المرور (بدون توكن)
            if ($data['type'] === 'password_reset') {
                return response()->json([
                    'status'  => true,
                    'message' => __('app.otp_verified_successfully'),
                ], 200);
            }

            // إذا كان التحقق لتسجيل حساب جديد
            return response()->json([
                'status'  => true,
                'message' => __('app.registered_successfully'),
                'user'    => new UserResource($data['user']),
                'token'   => $data['token'],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], $e->getCode() ?: 400);
        }
    }
    public function resetPassword(ResetPasswordRequest $request)
{
    $user = User::where('email', $request->email)->firstOrFail();

    $user->update([
        'password' => $request->password,
    ]);

    return response()->json([
        'message' => __('app.password_reset_successfully'),
    ], 200);
}
}
