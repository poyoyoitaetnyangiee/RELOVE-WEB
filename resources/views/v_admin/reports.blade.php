@extends('v_layouts.admin')

@section('title', 'Data Laporan')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold font-playfair" style="color:var(--umbra);">Data Laporan</h1>
            <p class="text-sm" style="color:var(--wicker);">Ringkasan performa &amp; kesehatan platform berdasarkan periode.</p>
        </div>

        <form method="GET" action="{{ route('admin.reports') }}" class="flex gap-2">
            <select name="period" onchange="this.form.submit()" class="input max-w-[180px]">
                <option value="7"  {{ $period == 7  ? 'selected' : '' }}>7 Hari Terakhir</option>
                <option value="30" {{ $period == 30 ? 'selected' : '' }}>30 Hari Terakhir</option>
                <option value="90" {{ $period == 90 ? 'selected' : '' }}>90 Hari Terakhir</option>
            </select>
        </form>
    </div>

    <p class="text-xs mb-6 inline-flex items-center gap-2" style="color:var(--wicker);">
        ℹ️ Statistik pada halaman ini bersifat read-only, khusus untuk monitoring.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">

        <div class="stat-card">
            <p class="text-xs font-semibold uppercase tracking-wide" style="color:var(--wicker);">User Baru</p>
            <p class="text-2xl font-bold mt-2" style="color:var(--umbra);">{{ number_format($newUsersCount) }}</p>
        </div>

        <div class="stat-card">
            <p class="text-xs font-semibold uppercase tracking-wide" style="color:var(--wicker);">Produk Baru</p>
            <p class="text-2xl font-bold mt-2" style="color:var(--umbra);">{{ number_format($newProductsCount) }}</p>
        </div>

    </div>

    <div class="bg-white rounded-2xl border p-6 mb-6" style="border-color:var(--border);">
        <h2 class="font-bold text-sm mb-5" style="color:var(--umbra);">Distribusi Status Produk</h2>
        <div class="space-y-3">
            @forelse($productStatusBreakdown as $status => $count)
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="badge badge-{{ $status }}">{{ $status }}</span>
                        <span style="color:var(--wicker);">{{ $count }} produk</span>
                    </div>
                    @php $totalAll = $productStatusBreakdown->sum(); @endphp
                    <div class="w-full h-2 rounded-full" style="background:var(--cautious-grey);">
                        <div class="h-2 rounded-full" style="width: {{ $totalAll > 0 ? ($count / $totalAll) * 100 : 0 }}%; background: var(--mindaro);"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm" style="color:var(--wicker);">Belum ada data produk.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl border" style="border-color:var(--border);">
        <div class="px-5 py-4" style="border-bottom:1px solid var(--border);">
            <h2 class="font-bold text-sm" style="color:var(--umbra);">Penjual Paling Aktif (periode ini)</h2>
        </div>
        <div class="p-5 space-y-4">
            @forelse($topSellers as $seller)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shrink-0"
                         style="background:var(--cautious-grey);color:var(--umbra);">
                        {{ strtoupper(substr($seller['user']->name ?? '-', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate">{{ $seller['user']->name ?? '-' }}</p>
                    </div>
                    <span class="text-sm font-bold" style="color:var(--umbra);">{{ $seller['total_produk'] }} produk baru</span>
                </div>
            @empty
                <p class="text-sm" style="color:var(--wicker);">Belum ada data penjual pada periode ini.</p>
            @endforelse
        </div>
    </div>

@endsection