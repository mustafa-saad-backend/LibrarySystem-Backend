<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WelcomeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $canManageBooks = $user->hasPermission('books');
        $canManageCategories = $user->hasPermission('categories');

        return view('admin.welcome', [
            'administrator' => $user,
            'booksCount' => $canManageBooks ? Book::count() : null,
            'categoriesCount' => $canManageCategories ? Category::count() : null,
            'canManageBooks' => $canManageBooks,
            'canManageCategories' => $canManageCategories,
            'welcomeDate' => now()->locale(app()->getLocale())->translatedFormat('l, d F Y'),
        ]);
    }
}
