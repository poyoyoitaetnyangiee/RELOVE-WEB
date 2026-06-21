@extends('v_layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-4">
        <a href="{{ route('dashboard') }}" class="hover:text-pink-500">Home</a> > 
        <a href="{{ route('explore') }}" class="hover:text-pink-500">Explore</a> > 
        <span class="text-gray-700">{{ $product->name }}</span>
    </div>
    
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6">
            <!-- Bagian Kiri: Gambar Produk -->
            <div>
                @php
                    $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
                    if (!is_array($images)) {
                        $images = [];
                    }
                    
                    $mainImage = count($images) > 0 
                        ? (str_starts_with($images[0], 'http') 
                            ? $images[0] 
                            : (file_exists(public_path('storage/' . $images[0])) 
                                ? asset('storage/' . $images[0]) 
                                : 'https://via.placeholder.com/500x500?text=' . urlencode($product->name)))
                        : 'https://via.placeholder.com/500x500?text=' . urlencode($product->name);
                @endphp
                
                <!-- Main Image -->
                <div class="bg-gray-100 rounded-lg overflow-hidden mb-4">
                    <img src="{{ $mainImage }}" 
                         alt="{{ $product->name }}"
                         id="mainImage"
                         class="w-full object-cover" style="height: 560px;">
                </div>
                
                <!-- Thumbnail Images -->
                @if(count($images) > 1)
                    <div class="grid grid-cols-5 gap-2">
                        @foreach($images as $index => $image)
                            @php
                                $thumbUrl = str_starts_with($image, 'http') 
                                    ? $image 
                                    : (file_exists(public_path('storage/' . $image)) 
                                        ? asset('storage/' . $image) 
                                        : 'https://via.placeholder.com/100x100?text=Photo');
                            @endphp
                            <div class="border rounded-lg overflow-hidden cursor-pointer hover:border-pink-500 transition 
                                        {{ $index == 0 ? 'border-pink-500' : 'border-gray-200' }}"
                                 onclick="document.getElementById('mainImage').src='{{ $thumbUrl }}'">
                                <img src="{{ $thumbUrl }}" 
                                     alt="Thumbnail {{ $index+1 }}"
                                     class="w-full h-20 object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            
            <!-- Bagian Kanan: Informasi Produk -->
            <div>
                <!-- Brand & Type -->
                <div class="flex flex-wrap gap-2 mb-3">
                    @if($product->brand)
                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm">
                             {{ $product->brand }}
                        </span>
                    @endif
                    @if($product->product_type)
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                            
                            {{ ucfirst(str_replace('_', ' ', $product->product_type)) }}
                        </span>
                    @endif
                    <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-sm">
                         👀 {{ $product->views }} x dilihat
                    </span>
                </div>
                
                <!-- Product Name -->
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-3">{{ $product->name }}</h1>
                
                <!-- Price -->
                <div class="mb-4">
                    <p class="text-3xl font-bold text-pink-500">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    @if($product->original_price)
                        <p class="text-gray-400 line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</p>
                        @php
                            $discount = (($product->original_price - $product->price) / $product->original_price) * 100;
                        @endphp
                        <p class="text-green-500 text-sm">Hemat {{ number_format($discount, 0) }}%</p>
                    @endif
                </div>
                
                <!-- Condition -->
                <div class="mb-4">
                    <span class="font-semibold text-gray-700">Kondisi:</span>
                    <span class="ml-2 px-3 py-1 rounded-full text-sm
                        @if($product->condition == 'like_new') bg-green-100 text-green-700
                        @elseif($product->condition == 'good') bg-blue-100 text-blue-700
                        @else bg-yellow-100 text-yellow-700 @endif">
                        {{ $product->condition == 'like_new' ? '✨ Seperti Baru' : ($product->condition == 'good' ? '👍 Bagus' : '📦 Cukup Baik') }}
                    </span>
                </div>
                
                <!-- Description -->
                <div class="border-t border-b py-4 mb-4">
                    <h3 class="font-semibold text-gray-800 mb-2">Deskripsi Produk</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                </div>
                
                <!-- Action Buttons -->
                <div class="space-y-3 mb-6">

                    {{-- Tambah Keranjang --}}
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full btn-primary text-white py-3 rounded-lg font-semibold text-lg">
                         Tambah ke Keranjang
                    </button>
                    </form>

                    {{-- Kirim Nego --}}
                    <button
                        type="button"
                        onclick="openNegoModal()"
                        class="w-full border-2 border-black rounded-lg py-3 font-semibold hover:bg-black hover:text-white">
                        💬 Kirim Nego
                    </button>

                    {{-- Kembali --}}
                    <a href="{{ route('explore') }}"
                       class="block w-full text-center bg-gray-500 text-white py-3 rounded-lg font-semibold hover:bg-gray-600 transition">
                        Kembali
                    </a>

                </div>
                
                <!-- Info Penjual / Toko -->
                <div class="bg-gradient-to-r from-pink-50 to-green-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-800 mb-3">🏪 Informasi Toko</h3>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            @if($product->user->avatar)
                                <img src="{{ Storage::url($product->user->avatar) }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-pink-500 to-green-500 flex items-center justify-center text-white text-xl font-bold">
                                    {{ substr($product->user->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-800">
                                    {{ $product->user->store_name ?? $product->user->name }}
                                </p>
                                @if($product->user->store_description)
                                    <p class="text-xs text-gray-500">{{ $product->user->store_description }}</p>
                                @endif
                                <p class="text-sm text-gray-500">📍 {{ $product->user->city ?? 'Lokasi tidak tersedia' }}</p>
                                <p class="text-sm text-gray-500">📦 {{ $product->user->products->count() }} produk</p>
                            </div>
                        </div>
                        
                        <a href="{{ route('store.show', $product->user) }}" 
                           class="text-pink-500 hover:text-pink-600 text-sm font-semibold">Lihat Semua Produk →</a>
                    </div>
                    
                    @if($product->user->phone)
                        <div class="mt-3 pt-3 border-t border-pink-100">
                            <p class="text-sm text-gray-600">📞 Hubungi Penjual: {{ $product->user->phone }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Produk Lain dari Toko (REDESIGN) ===== --}}
    @if(isset($sellerProducts) && $sellerProducts->count() > 0)
    <section class="plv-section">
        <div class="plv-section-header">
            <h2>🏪 Lainnya dari Toko Ini</h2>
            <a href="{{ route('explore') }}?seller={{ $product->user->id }}">Lihat Semua →</a>
        </div>
        <div class="plv-grid">
            @foreach($sellerProducts as $item)
                @php
                    $iImgs = is_string($item->images) ? json_decode($item->images, true) : $item->images;
                    $iImg = (is_array($iImgs) && count($iImgs) > 0)
                        ? (str_starts_with($iImgs[0], 'http') ? $iImgs[0] : (file_exists(public_path('storage/'.$iImgs[0])) ? asset('storage/'.$iImgs[0]) : 'https://via.placeholder.com/300x300'))
                        : 'https://via.placeholder.com/300x300';
                    $iDisc = $item->original_price ? round((($item->original_price - $item->price) / $item->original_price) * 100) : 0;
                @endphp
                <a href="{{ route('products.show', $item) }}" class="plv-card">
                    <div class="plv-card-img-wrap">
                        <img src="{{ $iImg }}" alt="{{ $item->name }}">
                        @if($iDisc > 0)<span class="card-disc-badge">Diskon {{ $iDisc }}%</span>@endif
                    </div>
                    <div class="plv-card-body">
                        @if($item->brand)<span class="card-brand">{{ $item->brand }}</span>@endif
                        <p class="card-name">{{ Str::limit($item->name, 45) }}</p>
                        <p class="card-price">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        @if($item->original_price)
                            <p class="card-orig">Rp {{ number_format($item->original_price, 0, ',', '.') }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ===== Produk Terkait (REDESIGN) ===== --}}
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
    <section class="plv-section">
        <div class="plv-section-header">
            <h2>🏷️ Produk Terkait</h2>
            <a href="{{ route('explore') }}?category={{ $product->category_id }}">Lihat Semua →</a>
        </div>
        <div class="plv-grid">
            @foreach($relatedProducts as $item)
                @php
                    $iImgs = is_string($item->images) ? json_decode($item->images, true) : $item->images;
                    $iImg = (is_array($iImgs) && count($iImgs) > 0)
                        ? (str_starts_with($iImgs[0], 'http') ? $iImgs[0] : (file_exists(public_path('storage/'.$iImgs[0])) ? asset('storage/'.$iImgs[0]) : 'https://via.placeholder.com/300x300'))
                        : 'https://via.placeholder.com/300x300';
                    $iDisc = $item->original_price ? round((($item->original_price - $item->price) / $item->original_price) * 100) : 0;
                @endphp
                <a href="{{ route('products.show', $item) }}" class="plv-card">
                    <div class="plv-card-img-wrap">
                        <img src="{{ $iImg }}" alt="{{ $item->name }}">
                        @if($iDisc > 0)<span class="card-disc-badge">Diskon {{ $iDisc }}%</span>@endif
                    </div>
                    <div class="plv-card-body">
                        @if($item->brand)<span class="card-brand">{{ $item->brand }}</span>@endif
                        <p class="card-name">{{ Str::limit($item->name, 45) }}</p>
                        <p class="card-price">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        @if($item->original_price)
                            <p class="card-orig">Rp {{ number_format($item->original_price, 0, ',', '.') }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

</div>

<style>
    /* ── Original Styles ── */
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
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(.95); }
        to   { opacity: 1; transform: scale(1); }
    }

    /* ── Redesign: Grid Bawah ── */
    .plv-section { margin-top: 48px; }
    .plv-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }
    .plv-section-header h2 { font-size: 20px; font-weight: 700; color: #1a1a1a; }
    .plv-section-header a  { font-size: 13px; color: #e91e8c; text-decoration: none; font-weight: 600; }
    .plv-section-header a:hover { text-decoration: underline; }

    .plv-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .plv-card {
        display: block;
        text-decoration: none;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #efefef;
        background: #fff;
        transition: transform .25s ease, box-shadow .25s ease;
        color: inherit;
    }
    .plv-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,.1);
    }
    .plv-card-img-wrap {
        position: relative;
        overflow: hidden;
        background: #f5f5f5;
    }
    .plv-card-img-wrap img {
        width: 100%;
        aspect-ratio: 1/1;
        object-fit: cover;
        display: block;
        transition: transform .3s ease;
    }
    .plv-card:hover .plv-card-img-wrap img { transform: scale(1.04); }

    .card-disc-badge {
        position: absolute;
        top: 8px;
        left: 8px;
        background: #e91e8c;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 20px;
    }
    .plv-card-body { padding: 10px 12px 14px; }
    .card-brand  { font-size: 11px; font-weight: 600; color: #7c3aed; display: block; margin-bottom: 3px; }
    .card-name   { font-size: 13px; font-weight: 600; color: #111; line-height: 1.4; margin-bottom: 4px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .card-price  { font-size: 14px; font-weight: 800; color: #e91e8c; }
    .card-orig   { font-size: 11px; color: #bbb; text-decoration: line-through; margin-top: 2px; }

    @media (max-width: 768px) {
        .plv-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    }
</style>

{{-- MODAL NEGO --}}
<div id="negoModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl w-full max-w-lg">
            <div class="p-5 border-b flex justify-between">
                <h2 class="text-xl font-bold">Nego Harga</h2>
                <button onclick="closeNegoModal()">✕</button>
            </div>
            <form action="{{ route('nego.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="p-5">
                    <div class="flex gap-4 mb-5">
                        @php
                            $firstImage = count($images) > 0 ? $mainImage : 'https://via.placeholder.com/100';
                        @endphp
                        <img src="{{ $firstImage }}" class="w-20 h-20 rounded-lg object-cover">
                        <div>
                            <h4 class="font-semibold">{{ $product->name }}</h4>
                            <p class="text-pink-500 font-bold mt-1">Rp {{ number_format($product->price,0,',','.') }}</p>
                        </div>
                    </div>
                    <label class="block font-semibold mb-2">Harga Tawaran Kamu</label>
                    <input type="number" name="offer_price" min="1000" required
                           class="w-full border rounded-lg px-4 py-3"
                           placeholder="Contoh: 150000">
                    <p class="text-xs text-gray-500 mt-2">Harga belum termasuk ongkos kirim</p>
                </div>
                <div class="p-5 border-t">
                    <button type="submit" class="w-full bg-black text-white py-3 rounded-lg font-semibold">
                        Kirim Nego
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openNegoModal() {
    document.getElementById('negoModal').classList.remove('hidden');
}
function closeNegoModal() {
    document.getElementById('negoModal').classList.add('hidden');
}
window.onclick = function(event) {
    const modal = document.getElementById('negoModal');
    if (event.target === modal) closeNegoModal();
}
</script>
@endsection