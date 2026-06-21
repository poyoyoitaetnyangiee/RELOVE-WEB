@extends('v_layouts.app')

@section('title', 'Explore Produk —')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Explore Produk</h1>
    
    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('explore') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-gray-700 mb-2">Kategori</label>
                <select name="category" class="w-full px-3 py-2 border rounded">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 mb-2">Cari Produk</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Nama produk..."
                       class="w-full px-3 py-2 border rounded">
            </div>
            
            <div>
                <label class="block text-gray-700 mb-2">Harga Min</label>
                <input type="number" name="min_price" value="{{ request('min_price') }}" 
                       placeholder="Min"
                       class="w-full px-3 py-2 border rounded">
            </div>
            
            <div>
                <label class="block text-gray-700 mb-2">Harga Max</label>
                <input type="number" name="max_price" value="{{ request('max_price') }}" 
                       placeholder="Max"
                       class="w-full px-3 py-2 border rounded">
            </div>
            
            <div class="md:col-span-4">
                <button type="submit" class="btn-primary text-white px-6 py-2 rounded">
                    <i class="fas fa-search"></i> Cari
                </button>
                <a href="{{ route('explore') }}" class="btn-secondary text-white px-6 py-2 rounded ml-2">
                    Reset
                </a>
            </div>
        </form>
    </div>
    
    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover transition">
                <img src="{{ asset('storage/' . ($product->images)[0]) }}" 
                     alt="{{ $product->name }}"
                     class="w-full h-48 object-cover">
                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $product->name }}</h3>
                    <p class="text-pink-500 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-sm text-gray-500">Kondisi: {{ ucfirst(str_replace('_', ' ', $product->condition)) }}</span>
                        <i class="fas fa-eye text-gray-400">{{ $product->views }}</i>
                    </div>
                    
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('products.show', $product) }}" 
                           class="flex-1 btn-secondary text-center text-white rounded-lg py-2">
                            Detail
                        </a>
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full btn-primary text-white rounded-lg py-2">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-12">
                <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Tidak ada produk yang ditemukan</p>
            </div>
        @endforelse
    </div>
    
    <div class="mt-8">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection