<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $canManageBooks = $user->hasPermission('books');
        $canManageCategories = $user->hasPermission('categories');
        $canManageOrders = $user->hasPermission('orders');

        return view('dashboard', [
            'canManageBooks' => $canManageBooks,
            'canManageCategories' => $canManageCategories,
            'canManageOrders' => $canManageOrders,
            'booksCount' => $canManageBooks ? Book::count() : null,
            'categoriesCount' => $canManageCategories ? Category::count() : null,
            'customersCount' => $user->isAdmin()
                ? User::where('role', User::ROLE_CUSTOMER)->count()
                : null,
            'employeesCount' => $user->isAdmin()
                ? User::where('role', User::ROLE_EMPLOYEE)->count()
                : null,
            'ordersCount' => $canManageOrders ? Order::count() : null,
            'pendingOrdersCount' => $canManageOrders
                ? Order::where('status', Order::STATUS_PENDING)->count()
                : null,
            'unpaidOrdersCount' => $canManageOrders
                ? Order::where('payment_status', Order::PAYMENT_UNPAID)->count()
                : null,
            'latestOrders' => $canManageOrders
                ? Order::with('user')->latest()->take(5)->get()
                : collect(),
            'lowStockBooks' => $canManageBooks
                ? Book::with('category')->where('quantity', '<=', 5)->orderBy('quantity')->take(5)->get()
                : collect(),
        ]);
    }
}
