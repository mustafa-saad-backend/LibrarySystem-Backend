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
    public function index(Request $request)
    {
        $users = User::query()
            ->withCount('orders')
            ->when($request->query('search'), function ($q, $term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('phone', 'like', "%{$term}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return response()->json([
            'message' => __('app.users'),
            'data' => UserResource::collection($users)
        ], 200);


        //     $user=User::all();
        //      return response()->json([
        //         'message' => __('app.users'),
        //         'user'=>UserResource::collection($user)
        //     ], 201);
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(RegisterRequest $request)
    // {
    //     $user = User::create($request->validated());
    //     return response()->json([
    //         'message' => __('app.registered_successfully'),
    //         'user' => new UserResource($user)
    //     ], 201);
    // }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return response()->json([
            'user' => new UserResource($user)
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(UpdateProfileRequest $request, string $id)
    // {
    //     $user = User::findOrFail($id);
    //     $user->update($request->validated());
    //     return response()->json([
    //         'message' => __('app.profile_updated'),
    //         'Book' => new UserResource($user)
    //     ], 201);
    // }

    public function toggleActive(User $user)
    {
        if ($user->isAdmin()) {
            return response()->json([
                'message' => __('app.cannot_toggle_admin')
            ], 422);
        }

        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'message' => __('app.user_status_updated'),
            'data' => new UserResource($user),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->isAdmin()) {
            return response()->json([
                'message' => __('app.cannot_delete_admin')
            ], 422);
        }

        if ($user->orders()->exists()) {
            return response()->json([
                'message' => __('app.user_has_orders')
            ], 422);
        }


        $user->delete();

        return response()->json([
            'message' => __('app.user_deleted')
        ]);

        // $user = User::findOrFail($id);
        // $user->delete();
        // return response()->json([
        //     'message' => __('app.user_deleted'),
        //     'book' => new UserResource($user)
        // ], 200);
    }
}
