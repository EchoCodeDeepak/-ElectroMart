<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $now = Carbon::now();
        $startOfThisMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $startOfThisMonth->copy()->subMonth();

        // Get real statistics
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $lowStockProducts = Product::where('stock', '<=', 10)->count();
        $averageOrderValue = $completedOrders > 0 ? $totalRevenue / $completedOrders : 0;
        $newCustomersThisMonth = User::where('created_at', '>=', $startOfThisMonth)->count();
        $orderCompletionRate = $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0;

        // Calculate percentage changes (comparing to last month)
        $lastMonthUsers = User::whereBetween('created_at', [$startOfLastMonth, $startOfThisMonth])->count();
        $thisMonthUsers = User::where('created_at', '>=', $startOfThisMonth)->count();
        $userGrowth = $lastMonthUsers > 0 ? (($thisMonthUsers - $lastMonthUsers) / $lastMonthUsers) * 100 : 0;

        $lastMonthOrders = Order::whereBetween('created_at', [$startOfLastMonth, $startOfThisMonth])->count();
        $thisMonthOrders = Order::where('created_at', '>=', $startOfThisMonth)->count();
        $orderGrowth = $lastMonthOrders > 0 ? (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100 : 0;

        $lastMonthRevenue = Order::where('status', 'completed')
            ->whereBetween('created_at', [$startOfLastMonth, $startOfThisMonth])
            ->sum('total_amount');
        $thisMonthRevenue = Order::where('status', 'completed')
            ->where('created_at', '>=', $startOfThisMonth)
            ->sum('total_amount');
        $revenueGrowth = $lastMonthRevenue > 0 ? (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : 0;
        
        $lastMonthProducts = Product::whereBetween('created_at', [$startOfLastMonth, $startOfThisMonth])->count();
        $thisMonthProducts = Product::where('created_at', '>=', $startOfThisMonth)->count();
        $productGrowth = $lastMonthProducts > 0 ? (($thisMonthProducts - $lastMonthProducts) / $lastMonthProducts) * 100 : 0;

        // Get recent orders for activity feed
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        // Get recent users
        $recentUsers = User::latest()->take(5)->get();

        // Get chart data for the last 7 days
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            $orders = Order::whereDate('created_at', $date)->count();
            $revenue = Order::where('status', 'completed')->whereDate('created_at', $date)->sum('total_amount');
            $chartData[] = [
                'date' => $date->format('M d'),
                'orders' => $orders,
                'revenue' => (float) $revenue
            ];
        }

        $categoryRevenueData = Category::query()
            ->leftJoin('products', 'categories.id', '=', 'products.category_id')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', function ($join) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->where('orders.status', '=', 'completed');
            })
            ->select(
                'categories.name',
                DB::raw('COALESCE(SUM(CASE WHEN orders.id IS NOT NULL THEN order_items.quantity * order_items.price ELSE 0 END), 0) as revenue')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('revenue')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'revenue' => (float) $item->revenue,
                ];
            })
            ->filter(function ($item) {
                return $item['revenue'] > 0;
            })
            ->values();

        // Get top products
        $topProducts = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        $users = User::all();
        $roles = Role::all();
        $permissions = Permission::all();

        return view('admin.dashboard', compact(
            'users', 'roles', 'permissions', 'totalUsers', 'totalOrders',
            'totalRevenue', 'totalProducts', 'totalCategories', 'userGrowth',
            'orderGrowth', 'revenueGrowth', 'recentOrders', 'chartData', 'topProducts', 'recentUsers',
            'pendingOrders', 'completedOrders', 'lowStockProducts', 'averageOrderValue',
            'newCustomersThisMonth', 'orderCompletionRate', 'productGrowth', 'categoryRevenueData'
        ));
    }

    public function createRole()
    {
        $permissions = Permission::all();
        return view('admin.create-role', compact('permissions'));
    }

    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array',
        ]);

        $role = Role::create(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('admin.dashboard')->with('success', 'Role created successfully.');
    }

    public function assignRole(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::find($request->user_id);
        $user->assignRole($request->role);

        return redirect()->route('admin.dashboard')->with('success', 'Role assigned successfully.');
    }

    public function createUser()
    {
        $roles = Role::all();
        return view('admin.create-user', compact('roles'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('admin.dashboard')->with('success', 'User created successfully.');
    }
}
