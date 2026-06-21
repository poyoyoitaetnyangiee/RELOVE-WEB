@extends('v_layouts.app')

@section('title', 'Dashboard Toko  —')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4">
    <div class="flex gap-6 items-start">

        {{-- ==============================
             SIDEBAR KIRI: Dashboard / Terjual / Dibeli
             ============================== --}}
        @include('v_orders._sidebar')

        {{-- ==============================
             KONTEN KANAN
             ============================== --}}
        <div class="flex-1 min-w-0">

            <div class="mb-5">
                <h1 class="text-xl font-bold text-gray-900">Dashboard Toko</h1>
                <p class="text-sm text-gray-500 mt-0.5">Ringkasan performa toko kamu di RE-LOVE</p>
            </div>

            {{-- ===== STAT CARDS ===== --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                {{-- Total Produk --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500 font-medium">Jumlah Produk</p>
                        <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-gray-900 mt-3">{{ $totalProducts }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $activeProducts }} aktif &middot; {{ $soldProducts }} terjual</p>
                </div>

                {{-- Produk Terjual --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500 font-medium">Produk Terjual</p>
                        <div class="w-9 h-9 rounded-xl bg-green-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-gray-900 mt-3">{{ $soldProducts }}</p>
                    <p class="text-xs text-gray-400 mt-1">
                        Rp {{ number_format($totalRevenue6m, 0, ',', '.') }} (6 bulan terakhir)
                    </p>
                </div>

                {{-- Rating Toko --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500 font-medium">Rating Toko</p>
                        <div class="w-9 h-9 rounded-xl bg-yellow-50 flex items-center justify-center">
                            <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L1.077 10.1c-.783-.57-.38-1.81.588-1.81h4.916a1 1 0 00.95-.69l1.518-4.674z" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-baseline gap-1 mt-3">
                        <p class="text-3xl font-bold text-gray-900">{{ $totalReviews > 0 ? number_format($avgRating, 1) : '0.0' }}</p>
                        <span class="text-sm text-gray-400">/ 5</span>
                    </div>
                    <div class="flex items-center gap-0.5 mt-1.5">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= round($avgRating) ? 'text-yellow-400' : 'text-gray-200' }}"
                                 fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L1.077 10.1c-.783-.57-.38-1.81.588-1.81h4.916a1 1 0 00.95-.69l1.518-4.674z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ $totalReviews > 0 ? $totalReviews . ' ulasan' : 'Belum ada ulasan' }}
                    </p>
                </div>

            </div>

            {{-- ===== RATING BREAKDOWN + SALES CHART ===== --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

                {{-- Breakdown bintang --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 lg:col-span-1">
                    <p class="text-sm font-semibold text-gray-800 mb-3">Distribusi Ulasan</p>

                    @if($totalReviews > 0)
                        <div class="space-y-2">
                            @foreach($ratingBreakdown as $star => $data)
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="w-8 text-gray-500 flex items-center gap-0.5">
                                        {{ $star }}
                                        <svg class="w-3 h-3 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L1.077 10.1c-.783-.57-.38-1.81.588-1.81h4.916a1 1 0 00.95-.69l1.518-4.674z" />
                                        </svg>
                                    </span>
                                    <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                        <div class="h-2 bg-yellow-400 rounded-full" style="width: {{ $data['percentage'] }}%"></div>
                                    </div>
                                    <span class="w-6 text-right text-gray-400">{{ $data['count'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-10 text-center">
                            <svg class="w-8 h-8 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L1.077 10.1c-.783-.57-.38-1.81.588-1.81h4.916a1 1 0 00.95-.69l1.518-4.674z" />
                            </svg>
                            <p class="text-sm text-gray-400">Belum ada ulasan bintang dari pembeli</p>
                        </div>
                    @endif
                </div>

                {{-- Grafik Penjualan --}}
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 lg:col-span-2">
                    <div class="flex items-center justify-between mb-1">
                        <p class="text-sm font-semibold text-gray-800">Grafik Penjualan</p>
                        <span class="text-xs text-gray-400">6 bulan terakhir</span>
                    </div>
                    <p class="text-xs text-gray-400 mb-3">
                        Total pendapatan: <span class="font-semibold text-gray-700">Rp {{ number_format($totalRevenue6m, 0, ',', '.') }}</span>
                    </p>

                    @if($totalRevenue6m > 0)
                        <div class="h-64">
                            <canvas id="salesChart"></canvas>
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-16 text-center">
                            <svg class="w-9 h-9 text-gray-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 14l3-3 3 3 5-5" />
                            </svg>
                            <p class="text-sm text-gray-400">Belum ada penjualan dalam 6 bulan terakhir</p>
                        </div>
                    @endif
                </div>

            </div>

        </div>{{-- /konten kanan --}}

    </div>{{-- /flex wrapper --}}
</div>

@if($totalRevenue6m > 0)
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.0/chart.umd.min.js"></script>
<script>
    (function () {
        const ctx = document.getElementById('salesChart');
        if (!ctx) return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($salesLabels),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($salesRevenue),
                    backgroundColor: '#ec4899',
                    borderRadius: 8,
                    maxBarThickness: 48,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (value) {
                                if (value >= 1000000) return 'Rp ' + (value / 1000000) + 'jt';
                                if (value >= 1000) return 'Rp ' + (value / 1000) + 'rb';
                                return 'Rp ' + value;
                            }
                        }
                    }
                }
            }
        });
    })();
</script>
@endpush
@endif
@endsection