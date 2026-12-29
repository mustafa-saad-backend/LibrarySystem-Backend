<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isCustomer() || $user->hasPermission('orders');
    }

    public function view(User $user, Order $order): bool
    {
        return $user->hasPermission('orders') || $user->id === $order->user_id;
    }

    public function create(User $user): bool
    {
        return $user->isCustomer();
    }

    public function update(User $user, Order $order): bool
    {
        return $user->hasPermission('orders');
    }

    public function markReceived(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && $order->canBeMarkedAsReceived();
    }

    public function delete(User $user, Order $order): bool
    {
        return false;
    }

    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }
}
