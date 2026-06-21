<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(User $user, Request $request)
    {
        // Langsung ambil produk dari user (tanpa pengecekan role)
        $query = Product::with(['category'])
                       ->where('user_id', $user->id)
                       ->where('status', 'available');
        
        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }
        
        // Filter by search
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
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
        
        // Ambil semua kategori untuk filter
        $categories = \App\Models\Category::all();
        
        // Statistik toko
        $totalProducts = Product::where('user_id', $user->id)->where('status', 'available')->count();
        $totalSold = Product::where('user_id', $user->id)->where('status', 'sold')->count();

        // Ulasan toko (penjual)
        $reviewsQuery  = Review::where('seller_id', $user->id);
        $totalReviews  = (clone $reviewsQuery)->count();
        $averageRating = $totalReviews > 0 ? round((clone $reviewsQuery)->avg('rating'), 1) : 0;

        $reviews = (clone $reviewsQuery)
            ->with(['user', 'product'])
            ->latest()
            ->paginate(8, ['*'], 'reviews_page');

        return view('v_store.show', compact(
            'user', 'products', 'categories', 'totalProducts', 'totalSold',
            'reviews', 'totalReviews', 'averageRating'
        ));
    }
}