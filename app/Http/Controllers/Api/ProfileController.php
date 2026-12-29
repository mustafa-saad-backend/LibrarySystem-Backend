<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{


    public function update(UpdateProfileRequest $request, User $user)
    {
        $user->update($request->validated());
     return response()->json([
            'message' => __('app.profile_updated'),
            'user' => new UserResource($user)
        ], 201);
    }
 public function show(User $user)
    {
        return response()->json([
            'user' => new UserResource($user)
        ], 200);
    }

    public function index(Request $request)
    {
        $orders = $request->user()
        ->orders()->count();

        return response()->json([
            'count' => $orders,
        ],200);
    }
}
