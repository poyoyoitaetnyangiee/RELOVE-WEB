<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers     = User::count();
        $totalSellers   = User::where('is_seller', true)->count();
        $totalBuyers    = User::where('is_seller', false)->count();

        $totalProducts  = Product::count();
        $activeProducts = Product::where('status', 'available')->count();
        $soldProducts   = Product::where('status', 'sold')->count();

        $totalOrders     = Order::count();
        $paidOrders      = Order::where('payment_status', 'paid')->count();
        $pendingOrders   = Order::where('payment_status', 'pending')->count();
        $totalRevenue    = Order::where('payment_status', 'paid')->sum('total_amount');

        $newUsersThisWeek    = User::where('created_at', '>=', now()->subDays(7))->count();
        $newProductsThisWeek = Product::where('created_at', '>=', now()->subDays(7))->count();

        $latestUsers = User::latest()->take(5)->get();
        $latestProducts = Product::with('user')->latest()->take(5)->get();
        $latestOrders = Order::with('user')->latest()->take(5)->get();

        return view('v_admin.dashboard', compact(
            'totalUsers',
            'totalSellers',
            'totalBuyers',
            'totalProducts',
            'activeProducts',
            'soldProducts',
            'totalOrders',
            'paidOrders',
            'pendingOrders',
            'totalRevenue',
            'newUsersThisWeek',
            'newProductsThisWeek',
            'latestUsers',
            'latestProducts',
            'latestOrders'
        ));
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('store_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            if ($request->type === 'seller') {
                $query->where('is_seller', true);
            } elseif ($request->type === 'buyer') {
                $query->where('is_seller', false);
            }
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('v_admin.users', compact('users'));
    }

    public function products(Request $request)
    {
        $query = Product::with(['user', 'category']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('v_admin.products', compact('products', 'categories'));
    }

    public function reports(Request $request)
    {
        $period = $request->get('period', '30');
        $startDate = now()->subDays((int) $period);

        $orders = Order::with('user')
            ->where('created_at', '>=', $startDate)
            ->latest()
            ->get();

        $totalRevenue   = $orders->where('payment_status', 'paid')->sum('total_amount');
        $totalOrders    = $orders->count();
        $paidOrders     = $orders->where('payment_status', 'paid')->count();
        $pendingOrders  = $orders->where('payment_status', 'pending')->count();
        $failedOrders   = $orders->whereIn('payment_status', ['failed', 'cancelled'])->count();

        $topSellers = Product::with('user')
            ->whereHas('user')
            ->where('created_at', '>=', $startDate)
            ->get()
            ->groupBy('user_id')
            ->map(function ($products) {
                return [
                    'user' => $products->first()->user,
                    'total_produk' => $products->count(),
                ];
            })
            ->sortByDesc('total_produk')
            ->take(5)
            ->values();

        // Urutkan secara kronologis (tanggal lama -> baru) agar grafik tidak terbalik
        $ordersPerDay = $orders->groupBy(function ($order) {
            return $order->created_at->format('Y-m-d');
        })->map(function ($group) {
            return $group->count();
        })->sortKeys();

        $newUsersCount = User::where('created_at', '>=', $startDate)->count();
        $newProductsCount = Product::where('created_at', '>=', $startDate)->count();

        $productStatusBreakdown = Product::select('status')
            ->get()
            ->groupBy('status')
            ->map(fn ($g) => $g->count());

        return view('v_admin.reports', compact(
            'period',
            'totalRevenue',
            'totalOrders',
            'paidOrders',
            'pendingOrders',
            'failedOrders',
            'topSellers',
            'ordersPerDay',
            'newUsersCount',
            'newProductsCount',
            'productStatusBreakdown'
        ));
    }
}