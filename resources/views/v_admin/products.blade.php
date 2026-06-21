@extends('v_layouts.admin')

@section('title', 'Data Produk')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold font-playfair" style="color:var(--umbra);">Data Produk</h1>
            <p class="text-sm" style="color:var(--wicker);">Daftar seluruh produk yang diunggah penjual (read-only).</p>
        </div>
    </div>

    

    <form method="GET" action="{{ route('admin.products') }}" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama produk atau brand..."
               class="input max-w-xs">

        <select name="category" class="input max-w-[180px]">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="status" class="input max-w-[160px]">
            <option value="">Semua Status</option>
            <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
            <option value="sold" {{ request('status') === 'sold' ? 'selected' : '' }}>Sold</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>

        <button type="submit" class="btn-primary"><i class="fas fa-magnifying-glass mr-1"></i> Cari</button>

        @if(request('search') || request('status') || request('category'))
            <a href="{{ route('admin.products') }}" style="background:var(--cautious-grey); color:var(--umbra); border-radius:9999px; padding:0.5rem 1.25rem; font-weight:600; font-size:0.875rem; display:flex; align-items:center;">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-2xl border overflow-x-auto" style="border-color:var(--border);">
        <table class="admin-table w-full">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Penjual</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Dilihat</th>
                    <th>Diunggah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 overflow-hidden" style="background:var(--cautious-grey);">
                                    @if(!empty($product->images[0]))
                                        <img src="{{ asset('storage/' . $product->images[0]) }}" class="w-full h-full object-cover" alt="">
                                    @else
                                        <i class="fas fa-shirt text-xs" style="color:var(--wicker);"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold truncate max-w-[180px]">{{ $product->name }}</p>
                                    <p class="text-xs truncate" style="color:var(--wicker);">{{ $product->brand ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->user->name ?? '-' }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $product->status }}">{{ $product->status }}</span></td>
                        <td>{{ number_format($product->views ?? 0) }}</td>
                        <td>{{ $product->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-10" style="color:var(--wicker);">Tidak ada produk ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>

@endsection