<?php

namespace App\Http\Controllers;

use App\Models\Catalog\Category;
use App\Models\Catalog\Product;
use App\Models\Identity\User;
use App\Models\Order\Order;
use App\Models\Order\OrderItem;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total');
        $todayRevenue = Order::whereDate('created_at', today())->sum('total');
        $yesterdayRevenue = Order::whereDate('created_at', today()->subDay())->sum('total');
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalProducts = Product::count();
        $totalCategories = Category::where('is_active', true)->count();
        $totalCustomers = User::count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        $salesByCategory = OrderItem::query()
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name as category_name', DB::raw('SUM(order_items.total) as total_sales'))
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_sales')
            ->get();

        $bestSellers = OrderItem::query()
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.id', 'products.name', 'products.price', DB::raw('SUM(order_items.quantity) as total_sold'))
            ->groupBy('products.id', 'products.name', 'products.price')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard_overview', compact(
            'totalOrders',
            'totalRevenue',
            'todayRevenue',
            'yesterdayRevenue',
            'pendingOrders',
            'totalProducts',
            'totalCategories',
            'totalCustomers',
            'recentOrders',
            'salesByCategory',
            'bestSellers'
        ));
    }

    public function customers()
    {
        $customers = User::with('role')->latest()->paginate(15);

        return view('admin.customers', compact('customers'));
    }

    public function inventory()
    {
        $products = Product::with('category')->latest()->paginate(15);

        return view('admin.inventory', compact('products'));
    }

    public function promotions()
    {
        return view('admin.promotions_coupons');
    }

    public function reports()
    {
        return view('admin.reports_analytics');
    }

    public function reviews()
    {
        return view('admin.reviews');
    }

    public function settings()
    {
        return view('admin.settings');
    }
}
