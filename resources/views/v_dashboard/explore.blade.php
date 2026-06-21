@extends('v_layouts.app')

@section('title', 'Explore Produk —')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">🛍️ Explore Produk</h1>
    
    <!-- Filter Section -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="GET" action="{{ route('explore') }}" id="filterForm">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Kategori -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">📁 Kategori</label>
                    <select name="category" id="categorySelect" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" data-name="{{ $category->name }}" 
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Merk/Brand -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">🏷️ Merk/Brand</label>
                    <select name="brand" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Semua Merk</option>
                        <optgroup label="Merk Populer">
                            <option value="Zara" {{ request('brand') == 'Zara' ? 'selected' : '' }}>Zara</option>
                            <option value="H&M" {{ request('brand') == 'H&M' ? 'selected' : '' }}>H&M</option>
                            <option value="Uniqlo" {{ request('brand') == 'Uniqlo' ? 'selected' : '' }}>Uniqlo</option>
                            <option value="Erigo" {{ request('brand') == 'Erigo' ? 'selected' : '' }}>Erigo</option>
                            <option value="Adidas" {{ request('brand') == 'Adidas' ? 'selected' : '' }}>Adidas</option>
                            <option value="Nike" {{ request('brand') == 'Nike' ? 'selected' : '' }}>Nike</option>
                            <option value="Levi's" {{ request('brand') == "Levi's" ? 'selected' : '' }}>Levi's</option>
                            <option value="Casio" {{ request('brand') == 'Casio' ? 'selected' : '' }}>Casio</option>
                            <option value="Rayban" {{ request('brand') == 'Rayban' ? 'selected' : '' }}>Rayban</option>
                        </optgroup>
                    </select>
                </div>
                
                <!-- Jenis Produk - DINAMIS -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">👕 Jenis Produk</label>
                    <select name="product_type" id="productTypeSelect" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Semua Jenis</option>
                    </select>
                </div>
                
                <!-- Kondisi -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">✨ Kondisi</label>
                    <select name="condition" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="">Semua Kondisi</option>
                        <option value="like_new" {{ request('condition') == 'like_new' ? 'selected' : '' }}>Seperti Baru</option>
                        <option value="good" {{ request('condition') == 'good' ? 'selected' : '' }}>Bagus</option>
                        <option value="fair" {{ request('condition') == 'fair' ? 'selected' : '' }}>Cukup Baik</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                <!-- Cari Produk -->
                <div class="lg:col-span-2">
                    <label class="block text-gray-700 mb-2 font-semibold">🔍 Cari Produk</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Nama produk, brand..."
                               class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                </div>
                
                <!-- Harga Min -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">💰 Harga Minimum</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" 
                               placeholder="Min"
                               class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                </div>
                
                <!-- Harga Max -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">💰 Harga Maksimum</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-gray-500">Rp</span>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" 
                               placeholder="Max"
                               class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <!-- Urutkan -->
                <div>
                    <label class="block text-gray-700 mb-2 font-semibold">📊 Urutkan</label>
                    <select name="sort" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Termahal</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Terpopuler</option>
                    </select>
                </div>
                
                <!-- Tombol -->
                <div class="flex gap-3 items-end">
                    <button type="submit" class="btn-primary text-white px-6 py-2 rounded-lg font-semibold">
                        <i class="fas fa-search"></i> 🔍 Cari Produk
                    </button>
                    <a href="{{ route('explore') }}" class="bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-600">
                        <i class="fas fa-undo-alt"></i> 🔄 Reset Filter
                    </a>
                </div>
            </div>
        </form>
    </div>
    
    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover transition duration-300 hover:shadow-xl">
                <div class="relative h-48 overflow-hidden bg-gray-100">
                    @php
                        $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                        if (!is_array($images)) {
                            $images = [];
                        }
                        $imageUrl = count($images) > 0 
                            ? (str_starts_with($images[0], 'http') 
                                ? $images[0] 
                                : (file_exists(public_path('storage/' . $images[0])) 
                                    ? asset('storage/' . $images[0]) 
                                    : 'https://via.placeholder.com/400x400?text=' . urlencode($product->name)))
                            : 'https://via.placeholder.com/400x400?text=' . urlencode($product->name);
                    @endphp
                    <img src="{{ $imageUrl }}" 
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <span class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-full text-xs font-semibold text-pink-500">
                         👀 {{ $product->views }}
                    </span>
                </div>
                
                <div class="p-4">
                    <!-- Brand, Type, dan Toko -->
                    <div class="flex flex-wrap gap-1 mb-2">
                        @if($product->brand)
                            <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-full">
                                 {{ $product->brand }}
                            </span>
                        @endif
                        @if($product->product_type)
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                                
                                {{ ucfirst(str_replace('_', ' ', $product->product_type)) }}
                            </span>
                        @endif
                        <!-- Nama Toko/Penjual -->
                        @if($product->user->store_name)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">
                                 {{ $product->user->store_name }}
                            </span>
                        @else
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                                 {{ $product->user->name }}
                            </span>
                        @endif
                    </div>
                    
                    <!-- Nama Produk -->
                    <h3 class="font-semibold text-gray-800 mb-1 line-clamp-2">{{ $product->name }}</h3>
                    
                    <!-- Harga -->
                    <p class="text-pink-500 font-bold text-xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    
                    <!-- Harga Original jika ada -->
                    @if($product->original_price)
                        <p class="text-gray-400 text-sm line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</p>
                    @endif
                    
                    <!-- Tombol Aksi -->
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('products.show', $product) }}" 
                           class="flex-1 btn-secondary text-center text-white rounded-lg py-2 text-sm font-semibold">
                            Detail
                        </a>
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full btn-primary text-white rounded-lg py-2 text-sm font-semibold">
                                Beli
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 text-center py-12">
                <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">📭 Tidak ada produk yang ditemukan</p>
                <a href="{{ route('explore') }}" class="btn-primary inline-block text-white px-6 py-2 rounded-lg mt-4">
                    🔄 Reset Filter
                </a>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->withQueryString()->links() }}
    </div>
</div>

@push('scripts')
<script>
// Data jenis produk berdasarkan kategori
const productTypes = {
    'Fashion Wanita': {
        'kemeja_wanita': 'Kemeja Wanita',
        'kaos_wanita': 'Kaos Wanita',
        'blouse': 'Blouse',
        'dress': 'Dress / Gaun',
        'kebaya': 'Kebaya',
        'kaus_wanita': 'Kaus / Hoodie Wanita',
        'jaket_wanita': 'Jaket Wanita',
        'rok': 'Rok',
        'legging': 'Legging',
        'celana_panjang': 'Celana Panjang',
        'celana_pendek': 'Celana Pendek',
        'jeans': 'Jeans'
    },
    'Fashion Pria': {
        'kemeja_pria': 'Kemeja Pria',
        'kaos_pria': 'Kaos Pria',
        'polo_pria': 'Polo Shirt Pria',
        'kaus_pria': 'Kaus / Hoodie Pria',
        'jaket_pria': 'Jaket Pria',
        'celana_panjang': 'Celana Panjang',
        'celana_pendek': 'Celana Pendek',
        'jeans': 'Jeans'
    },
    'Aksesoris': {
        'tas': 'Tas',
        'dompet': 'Dompet',
        'topi': 'Topi',
        'ikat_pinggang': 'Ikat Pinggang',
        'jam_tangan': 'Jam Tangan',
        'kacamata': 'Kacamata',
        'perhiasan': 'Perhiasan',
        'sepatu_olahraga': 'Sepatu Olahraga',
        'sepatu_casual': 'Sepatu Casual',
        'sneakers': 'Sneakers',
        'sandal': 'Sandal'
    }
};

// Fungsi untuk update jenis produk berdasarkan kategori
function updateProductTypes() {
    const categorySelect = document.getElementById('categorySelect');
    const productTypeSelect = document.getElementById('productTypeSelect');
    const selectedOption = categorySelect.options[categorySelect.selectedIndex];
    const categoryName = selectedOption.getAttribute('data-name');
    const currentValue = '{{ request('product_type') }}';
    
    // Clear current options
    productTypeSelect.innerHTML = '<option value="">Semua Jenis</option>';
    
    // If no category selected or category not found, show all types
    if (!categoryName || !productTypes[categoryName]) {
        const allTypes = {};
        Object.values(productTypes).forEach(types => {
            Object.assign(allTypes, types);
        });
        
        for (const [value, label] of Object.entries(allTypes)) {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = label;
            if (currentValue === value) {
                option.selected = true;
            }
            productTypeSelect.appendChild(option);
        }
    } else {
        const types = productTypes[categoryName];
        for (const [value, label] of Object.entries(types)) {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = label;
            if (currentValue === value) {
                option.selected = true;
            }
            productTypeSelect.appendChild(option);
        }
    }
}

// Event listener untuk perubahan kategori
const categorySelect = document.getElementById('categorySelect');
if (categorySelect) {
    categorySelect.addEventListener('change', function() {
        updateProductTypes();
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateProductTypes();
});
</script>
@endpush

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.card-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
</style>
@endsection