<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'total_products' => Product::count(),
            'low_stock_products' => Product::whereColumn('stock', '<=', 'low_stock_threshold')->where('stock', '>', 0)->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
            'total_categories' => Category::count(),
            'total_users' => User::where('is_admin', false)->count(),
        ];

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        $topProducts = Product::with('category')->withCount([
            'orderItems as total_sold' => function ($query) {
                $query->select(DB::raw('COALESCE(SUM(quantity), 0)'));
            },
            'orderItems as total_revenue' => function ($query) {
                $query->select(DB::raw('COALESCE(SUM(quantity * price), 0)'));
            },
        ])
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where(function ($query) {
                $query->whereColumn('stock', '<=', 'low_stock_threshold')
                    ->orWhere('stock', 0);
            })
            ->orderBy('stock')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts', 'lowStockProducts'));
    }
}
