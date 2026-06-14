<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\MenuItem;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->role !== 'admin') {
            return redirect()->route('home');
        }

        // Get all data
        $totalUsers = User::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalOrders = Order::count();
        $totalRestaurants = Restaurant::count();
        $totalMenuItems = MenuItem::count();

        // Get recent orders with relationships
        $recentOrders = Order::with(['user', 'restaurant', 'items'])
            ->latest()
            ->limit(10)
            ->get();

        // Get all users
        $users = User::all();

        // Get all restaurants
        $restaurants = Restaurant::all();

        // Get all menu items with relationships
        $menuItems = MenuItem::with(['restaurant', 'category'])
            ->get();

        return view('admin', [
            'totalUsers' => $totalUsers,
            'totalCustomers' => $totalCustomers,
            'totalAdmins' => $totalAdmins,
            'totalOrders' => $totalOrders,
            'totalRestaurants' => $totalRestaurants,
            'totalMenuItems' => $totalMenuItems,
            'recentOrders' => $recentOrders,
            'users' => $users,
            'restaurants' => $restaurants,
            'menuItems' => $menuItems,
        ]);
    }
}
