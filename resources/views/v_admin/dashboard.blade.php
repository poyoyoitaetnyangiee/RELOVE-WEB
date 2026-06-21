@extends('v_layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold font-playfair" style="color:var(--umbra);">Dashboard Monitoring</h1>
            <p class="text-sm" style="color:var(--wicker);">Pantau kesehatan platform RE-LOVE secara real-time. Halaman ini bersifat read-only.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wide" style="color:var(--wicker);">Total User</p>
                <div class="w-9 h-9 rounded-full flex items-center justify-center" style="background:rgba(214,239,112,0.18);">
                    <span style="font-size:16px;">👥</span>
                </div>
            </div>
            <p class="text-3xl font-bold mt-3" style="color:var(--umbra);">{{ number_format($totalUsers) }}</p>
            <p class="text-xs mt-1" style="color:var(--wicker);">{{ $totalSellers }} seller &middot; {{ $totalBuyers }} buyer &middot; +{{ $newUsersThisWeek }} minggu ini</p>
        </div>

        <div class="stat-card">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wide" style="color:var(--wicker);">Total Produk</p>
                <div class="w-9 h-9 rounded-full flex items-center justify-center" style="background:#e0edff;">
                    <span style="font-size:16px;">🛍️</span>
                </div>
            </div>
            <p class="text-3xl font-bold mt-3" style="color:var(--umbra);">{{ number_format($totalProducts) }}</p>
            <p class="text-xs mt-1" style="color:var(--wicker);">{{ $activeProducts }} tersedia &middot; {{ $soldProducts }} terjual &middot; +{{ $newProductsThisWeek }} minggu ini</p>
        </div>

    </div>

    @if($pendingOrders > 0)
        <div class="alert mb-8" style="background:#fff7ed; border:1px solid #fed7aa; color:#c2410c;">
            ⚠️
            Ada {{ $pendingOrders }} order dengan status pending. Pantau apakah ini normal atau ada gangguan pada sistem pembayaran.
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white rounded-2xl border" style="border-color:var(--border);">
            <div class="flex items-center justify-between px-5 py-4" style="border-bottom:1px solid var(--border);">
                <h2 class="font-bold text-sm" style="color:var(--umbra);">User Terbaru</h2>
                <a href="{{ route('admin.users') }}" class="text-xs font-semibold" style="color:#5a6e00;">Lihat semua &rarr;</a>
            </div>
            <div class="p-5 space-y-4">
                @forelse($latestUsers as $user)
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-xs shrink-0"
                             style="background:var(--cautious-grey);color:var(--umbra);">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold truncate" style="color:var(--umbra);">{{ $user->name }}</p>
                            <p class="text-xs truncate" style="color:var(--wicker);">{{ $user->email }}</p>
                        </div>
                        @if($user->role === 'admin')
                            <span class="badge badge-admin">admin</span>
                        @else
                            <span class="badge badge-{{ $user->is_seller ? 'seller' : 'buyer' }}">{{ $user->is_seller ? 'seller' : 'buyer' }}</span>
                        @endif
                    </div>
                @empty
                    <p class="text-sm" style="color:var(--wicker);">Belum ada user.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl border" style="border-color:var(--border);">
            <div class="flex items-center justify-between px-5 py-4" style="border-bottom:1px solid var(--border);">
                <h2 class="font-bold text-sm" style="color:var(--umbra);">Produk Terbaru</h2>
                <a href="{{ route('admin.products') }}" class="text-xs font-semibold" style="color:#5a6e00;">Lihat semua &rarr;</a>
            </div>
            <div class="p-5 space-y-4">
                @forelse($latestProducts as $product)
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 overflow-hidden" style="background:var(--cautious-grey);">
                            @if(!empty($product->images[0]))
                                <img src="{{ asset('storage/' . $product->images[0]) }}" class="w-full h-full object-cover" alt="">
                            @else
                                <span style="font-size:14px;">👕</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold truncate" style="color:var(--umbra);">{{ $product->name }}</p>
                            <p class="text-xs truncate" style="color:var(--wicker);">oleh {{ $product->user->name ?? '-' }}</p>
                        </div>
                        <span class="badge badge-{{ $product->status }}">{{ $product->status }}</span>
                    </div>
                @empty
                    <p class="text-sm" style="color:var(--wicker);">Belum ada produk.</p>
                @endforelse
            </div>
        </div>

    </div>

@endsection