<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->where('role', User::ROLE_CUSTOMER)
            ->withCount('orders')
            ->when($request->query('search'), function ($query, $term) {
                $query->where(function ($searchQuery) use ($term) {
                    $searchQuery->where('name', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users'));
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if (! $user->isCustomer()) {
            return back()->with('error', __('app.cannot_manage_staff_from_users'));
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', __('app.user_status_updated'));
    }

    public function destroy(User $user): RedirectResponse
    {
        if (! $user->isCustomer()) {
            return back()->with('error', __('app.cannot_manage_staff_from_users'));
        }

        if ($user->orders()->exists()) {
            return back()->with('error', __('app.user_has_orders'));
        }

        $user->delete();

        return back()->with('success', __('app.user_deleted'));
    }
}
