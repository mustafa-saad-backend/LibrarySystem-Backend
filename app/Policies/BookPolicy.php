<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('books');
    }

    public function view(User $user, Book $book): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('books');
    }

    public function update(User $user, Book $book): bool
    {
        return $user->hasPermission('books');
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->hasPermission('books');
    }

    public function restore(User $user, Book $book): bool
    {
        return false;
    }

    public function forceDelete(User $user, Book $book): bool
    {
        return false;
    }
}
