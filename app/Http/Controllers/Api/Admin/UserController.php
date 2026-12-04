<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user=User::all();
         return response()->json([
            'message' => __('app.users'),
            'user'=>UserResource::collection($user)
        ], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RegisterRequest $request)
    {
        $user = User::create($request->validated());
        return response()->json([
            'message' => __('app.registered_successfully'),
            'user' => new UserResource($user)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user=User::findOrFail($id);
         return response()->json([
        'user'=>new UserResource($user)
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfileRequest $request, string $id)
    {
         $user = User::findOrFail($id);
        $user->update($request->validated());
        return response()->json([
       'message' => __('app.profile_updated'),
        'Book'=>new UserResource($user)
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $user = User::findOrFail($id);
        $user->delete();
        return response()->json([
            'message' => __('app.user_deleted'),
            'book'=>new UserResource($user)
        ], 200);
    }
}
