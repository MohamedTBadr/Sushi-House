<?php

namespace App\Http\Controllers;

use App\Models\Catalog\Category;
use App\Models\Catalog\Product;
use App\Models\Identity\User;
use App\Models\Order\Order;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total');
        $totalProducts = Product::count();
        $totalCustomers = User::count();
        $recentOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard_overview', compact(
            'totalOrders',
            'totalRevenue',
            'totalProducts',
            'totalCustomers',
            'recentOrders'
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
