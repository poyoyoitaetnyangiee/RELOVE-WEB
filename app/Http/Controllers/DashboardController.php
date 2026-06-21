<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil produk terbaru untuk ditampilkan di home
        $featuredProducts = Product::with(['user', 'category'])
                                   ->where('status', 'available')
                                   ->latest()
                                   ->take(8)
                                   ->get();
        
        // Ambil produk populer (banyak dilihat)
        $popularProducts = Product::with(['user', 'category'])
                                  ->where('status', 'available')
                                  ->orderBy('views', 'desc')
                                  ->take(4)
                                  ->get();
        
        // Ambil produk dengan harga terbaik
        $bestDeals = Product::with(['user', 'category'])
                            ->where('status', 'available')
                            ->whereNotNull('original_price')
                            ->orderByRaw('(original_price - price) / original_price DESC')
                            ->take(4)
                            ->get();
        
        $categories = Category::all();
        $userProducts = Product::where('user_id', Auth::id())->count();
        $totalProducts = Product::where('status', 'available')->count();
        
        return view('v_dashboard.index', compact(
            'featuredProducts', 
            'popularProducts', 
            'bestDeals', 
            'categories', 
            'userProducts',
            'totalProducts'
        ));
    }

    public function explore(Request $request)
    {
        $query = Product::with(['user', 'category'])
                       ->where('status', 'available');
        
        // Filter by search
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by category
        // Catatan: parameter "category" bisa datang dari dua tempat berbeda:
        // 1) Dropdown "Kategori" di form Explore -> kirim category_id (angka), contoh: 2
        // 2) Menu nav atas (Wanita/Pria/Aksesoris/Branded/Sale) -> kirim slug/kata kunci, contoh: "fashion-wanita", "branded", "sale"
        if ($request->has('category') && $request->category != '') {
            $categoryParam = $request->category;

            if ($categoryParam === 'sale') {
                // "Sale" bukan kategori, tapi produk yang sedang diskon
                // (harga jual lebih rendah dari harga asli)
                $query->whereNotNull('original_price')
                      ->whereColumn('price', '<', 'original_price');
            } elseif ($categoryParam === 'branded') {
                // "Branded" bukan kategori, tapi produk dengan brand
                // yang termasuk daftar brand ternama. Edit daftar ini
                // sesuai kebutuhan toko.
                $brandedBrands = [
                    'Zara', 'H&M', 'Uniqlo', 'Adidas', 'Nike', 'Levi\'s',
                    'Forever 21', 'Gucci', 'Louis Vuitton', 'Chanel',
                ];
                $query->whereIn('brand', $brandedBrands);
            } elseif (is_numeric($categoryParam)) {
                // Datang dari dropdown filter Explore (category_id)
                $query->where('category_id', $categoryParam);
            } else {
                // Datang dari menu nav atas (slug kategori)
                $query->whereHas('category', function ($q) use ($categoryParam) {
                    $q->where('slug', $categoryParam);
                });
            }
        }
        
        // Filter by brand
        if ($request->has('brand') && $request->brand != '') {
            $query->where('brand', $request->brand);
        }
        
        // Filter by product type
        if ($request->has('product_type') && $request->product_type != '') {
            $query->where('product_type', $request->product_type);
        }
        
        // Filter by condition
        if ($request->has('condition') && $request->condition != '') {
            $query->where('condition', $request->condition);
        }
        
        // Filter by price range
        if ($request->has('min_price') && $request->min_price != '') {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Sort options
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            default:
                $query->latest();
                break;
        }
        
        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();
        
        return view('v_dashboard.explore', compact('products', 'categories'));
    }

    public function myProducts()
    {
        $products = Product::where('user_id', Auth::id())->latest()->paginate(10);
        return view('v_dashboard.myproducts', compact('products'));
    }
}