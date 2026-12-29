<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function index(Request $request)
    {
        $users = User::query()
            ->where('role', User::ROLE_CUSTOMER)
            ->withCount('orders')
            ->when($request->query('search'), function ($query, $term) {
                $query->where(function ($searchQuery) use ($term) {
                    $searchQuery->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
        return response()->json([
            'message' => __('app.users'),
            'data' => UserResource::collection($users)
        ], 200);

    }



    public function show(User $user)
    {
        if (! $user->isCustomer()) {
            return response()->json(['message' => __('app.not_found')], 404);
        }

        return response()->json([
            'user' => new UserResource($user)
        ], 200);
    }



    public function toggleActive(User $user)
    {
        if (! $user->isCustomer()) {
            return response()->json([
                'message' => __('app.cannot_manage_staff_from_users')
            ], 422);
        }

        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'message' => __('app.user_status_updated'),
            'data' => new UserResource($user),
        ]);
    }


    public function destroy(User $user)
    {
        if (! $user->isCustomer()) {
            return response()->json([
                'message' => __('app.cannot_manage_staff_from_users')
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


    }
}
