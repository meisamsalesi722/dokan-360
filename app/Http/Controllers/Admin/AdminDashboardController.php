<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content\Comment;
use App\Models\Market\Order;
use App\Models\Market\Product;
use App\Models\Ticket\Ticket;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'paid_revenue' => (int) Order::where('payment_status', 1)->sum('order_final_amount'),
            'orders_today' => Order::where('created_at', '>=', now()->startOfDay())->count(),
            'orders_awaiting' => Order::where('order_status', 0)->count(),
            'orders_unpaid' => Order::where('payment_status', 0)->count(),
            'products' => Product::count(),
            'customers' => User::where('user_type', 0)->count(),
            'comments_pending' => Comment::where('approved', 0)->count(),
            'tickets_open' => Ticket::where('status', 0)->count(),
        ];

        return view('admin.index', compact('stats'));
    }
}
