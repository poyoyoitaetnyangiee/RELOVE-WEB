<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class SellerDashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // ===== Jumlah produk =====
        $totalProducts  = Product::where('user_id', $userId)->count();
        $activeProducts = Product::where('user_id', $userId)->where('status', 'available')->count();
        $soldProducts   = Product::where('user_id', $userId)->where('status', 'sold')->count();

        // ===== Rating toko (dari ulasan bintang) =====
        $reviewStats = Review::where('seller_id', $userId)
            ->selectRaw('COUNT(*) as total_reviews, COALESCE(AVG(rating), 0) as avg_rating')
            ->first();

        $totalReviews = (int) ($reviewStats->total_reviews ?? 0);
        $avgRating    = round((float) ($reviewStats->avg_rating ?? 0), 1);

        // Distribusi bintang 1-5 (untuk bar kecil di kartu rating)
        $ratingBreakdown = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = Review::where('seller_id', $userId)->where('rating', $star)->count();
            $ratingBreakdown[$star] = [
                'count'      => $count,
                'percentage' => $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0,
            ];
        }

        // ===== Grafik penjualan (6 bulan terakhir) =====
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $months->push(Carbon::now()->subMonths($i)->startOfMonth());
        }

        // Ambil item dari order yang sudah completed milik produk seller ini,
        // lalu kelompokkan per bulan di PHP (agar tidak tergantung fungsi SQL spesifik DB).
        $rows = OrderItem::join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('products.user_id', $userId)
            ->where('orders.status', 'completed')
            ->where('orders.created_at', '>=', $months->first())
            ->select(
                'orders.id as order_id',
                'orders.created_at as order_created_at',
                'order_items.price',
                'order_items.quantity'
            )
            ->get();

        $revenueByMonth = [];
        $orderIdsByMonth = [];

        foreach ($rows as $row) {
            $key = Carbon::parse($row->order_created_at)->format('Y-m');
            $revenueByMonth[$key] = ($revenueByMonth[$key] ?? 0) + ($row->price * $row->quantity);
            $orderIdsByMonth[$key][$row->order_id] = true;
        }

        $salesLabels  = [];
        $salesRevenue = [];
        $salesOrders  = [];

        foreach ($months as $month) {
            $key = $month->format('Y-m');
            $salesLabels[]  = $month->translatedFormat('M Y');
            $salesRevenue[] = (float) ($revenueByMonth[$key] ?? 0);
            $salesOrders[]  = isset($orderIdsByMonth[$key]) ? count($orderIdsByMonth[$key]) : 0;
        }

        $totalRevenue6m = array_sum($salesRevenue);

        return view('v_orders.dashboard', [
            'type'            => 'dashboard',
            'totalProducts'   => $totalProducts,
            'activeProducts'  => $activeProducts,
            'soldProducts'    => $soldProducts,
            'avgRating'       => $avgRating,
            'totalReviews'    => $totalReviews,
            'ratingBreakdown' => $ratingBreakdown,
            'salesLabels'     => $salesLabels,
            'salesRevenue'    => $salesRevenue,
            'salesOrders'     => $salesOrders,
            'totalRevenue6m'  => $totalRevenue6m,
        ]);
    }
}