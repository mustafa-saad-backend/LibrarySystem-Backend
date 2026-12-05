<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest as AuthLoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function Register(RegisterRequest $request)
    {

        $user = User::create($request->validated());
        $token = $user->createToken('auth_Token')->plainTextToken;

        return response()->json([
            'message' => __('app.registered_successfully'),
            'user' => new UserResource($user),
            'token' => $token
        ], 201);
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
                'message' => __('auth.failed') // Invalid credentials
            ], 401);
        }

        $user = Auth::user();

        if(!$user->is_active){
            return response()->json([
                'message' => __('app.account_disabled')
                ], 403);
        }

        /** @var \App\Models\User $user */
        $token = $user->createToken('auth_Token')->plainTextToken;

        return response()->json([
            'message' => __('app.logged_in_successfully'),
            'user' => new UserResource($user),
            'token' => $token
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
}
