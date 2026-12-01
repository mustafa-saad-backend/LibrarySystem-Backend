<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function Register(RegisterRequest $request){

        $user = User::create($request->validated());
         $token = $user->createToken('auth_Token')->plainTextToken;
        return response()->json(['message'=>'User Registered succefully', 'user' => new UserResource($user), 'token'=>$token], 201);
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
            'message' => 'invalid email or password' // Invalid credentials
        ], 401);
    }

    $user = Auth::user();
    $token = $user->createToken('auth_Token')->plainTextToken;

    return response()->json([
        'message' => 'User Login successfully',
        'user' => new UserResource($user),
        'Token' => $token
    ], 200);
}

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'logout Successful'
        ]);
    }





}
