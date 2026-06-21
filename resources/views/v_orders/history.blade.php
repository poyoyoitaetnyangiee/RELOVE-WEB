@extends('v_layouts.app')

@section('title', (isset($type) && $type == 'purchases') ? 'Pembelian - RE-LOVE' : 'Pesanan Terjual - RE-LOVE')

@section('content')
@push('styles')
<style>
    /* ===== Star rating widget (radio-based, no JS needed) ===== */
    .star-rating {
        display: inline-flex;
        flex-direction: row-reverse;
        gap: 2px;
    }
    .star-rating input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }
    .star-rating label {
        cursor: pointer;
        font-size: 26px;
        line-height: 1;
        color: #e5e7eb; /* gray-200 */
        transition: color 0.15s ease;
    }
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #f59e0b; /* amber-500 */
    }
    .star-rating-readonly {
        display: inline-flex;
        gap: 2px;
        font-size: 18px;
        line-height: 1;
        color: #e5e7eb;
    }
    .star-rating-readonly .filled {
        color: #f59e0b;
    }
</style>
@endpush
<div class="max-w-5xl mx-auto py-8 px-4">
    <div class="flex gap-6 items-start">

        {{-- ==============================
             SIDEBAR KIRI: Dashboard / Terjual / Dibeli
             ============================== --}}
        @include('v_orders._sidebar')

        {{-- KONTEN KANAN --}}
        <div class="flex-1 bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- Filter Tabs --}}
            @php
                $currentStatus = request('status', 'all');
                $filters = [
                    'all'         => 'Semua',
                    'pending'     => 'Pending',
                    'processing'  => 'Dalam Proses',
                    'shipped'     => 'Dikirim',
                    'cancelled'   => 'Dibatalkan',
                    'completed'   => 'Selesai',
                ];
            @endphp
            <div class="flex flex-wrap gap-2 px-5 py-4 border-b border-gray-100">
                @foreach($filters as $key => $label)
                    <a href="{{ request()->fullUrlWithQuery(['status' => $key]) }}"
                       class="px-4 py-1.5 rounded-full text-sm border transition-colors
                           {{ $currentStatus === $key
                               ? 'border-gray-900 text-gray-900 font-semibold'
                               : 'border-gray-200 text-gray-500 hover:border-gray-400 hover:text-gray-700' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            {{-- Order List atau Empty State --}}
            @if($orders->isEmpty())
                <div class="flex flex-col items-center justify-center py-24 text-center px-6">
                    <div class="bg-gray-100 rounded-full p-5 mb-4">
                        <svg class="w-9 h-9 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 6h13M7 13l-1.5-4
                                     M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                        </svg>
                    </div>
                    @if(isset($type) && $type == 'purchases')
                        <p class="font-semibold text-gray-800 text-base">Belum ada pembelian</p>
                        <p class="text-sm text-gray-400 mt-1">Kalau kamu beli barang, bakal muncul di sini</p>
                    @else
                        <p class="font-semibold text-gray-800 text-base">Belum ada penjualan</p>
                        <p class="text-sm text-gray-400 mt-1">Kalau kamu jual barang, bakal muncul di sini</p>
                    @endif
                </div>

            @else
                <div class="divide-y divide-gray-100">
                    @foreach($orders as $order)
                        <div class="p-5">

                            {{-- Header Order --}}
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <p class="text-sm text-gray-500">
                                        No. Pesanan:
                                        <span class="font-semibold text-gray-800">{{ $order->order_number }}</span>
                                    </p>
                                    <p class="text-sm text-gray-500 mt-0.5">
                                        Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($order->status == 'pending')        bg-yellow-100 text-yellow-700
                                    @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                                    @elseif($order->status == 'shipped')    bg-purple-100 text-purple-700
                                    @elseif($order->status == 'completed')  bg-green-100 text-green-700
                                    @elseif($order->status == 'cancelled')  bg-red-100 text-red-600
                                    @else bg-gray-100 text-gray-600
                                    @endif">
                                    @if($order->status == 'pending')        Pending
                                    @elseif($order->status == 'processing') Dalam Proses
                                    @elseif($order->status == 'shipped')    Dikirim
                                    @elseif($order->status == 'completed')  Selesai
                                    @elseif($order->status == 'cancelled')  Dibatalkan
                                    @else {{ ucfirst($order->status) }}
                                    @endif
                                </span>
                            </div>

                            {{-- Item Produk --}}
                            {{-- Item Produk --}}
                            @foreach($order->items as $item)
                                <div class="flex gap-4 mb-4 pb-4 border-b border-gray-50 last:border-0 last:mb-0 last:pb-0">
                                    <img src="{{ asset('storage/' . ($item->product->images)[0]) }}"
                                         alt="{{ $item->product->name }}"
                                         class="w-16 h-16 object-cover rounded-xl flex-shrink-0">
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800 text-sm">{{ $item->product->name }}</p>
                                        <p class="text-gray-500 text-sm mt-0.5">Jumlah: {{ $item->quantity }}</p>
                                        <p class="text-pink-500 font-bold text-sm mt-0.5">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </p>

                                        {{-- ===== ULASAN (khusus Dibeli & Selesai) ===== --}}
                                        @if(isset($type) && $type == 'purchases' && $order->status == 'completed')
                                            <div class="mt-2">
                                                @if($item->review)
                                                    <div class="flex items-center gap-2">
                                                        <span class="star-rating-readonly">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <span class="{{ $i <= $item->review->rating ? 'filled' : '' }}">★</span>
                                                            @endfor
                                                        </span>
                                                        <span class="text-xs text-gray-400">Ulasan kamu</span>
                                                    </div>
                                                    @if($item->review->comment)
                                                        <p class="text-xs text-gray-500 mt-1 italic">"{{ $item->review->comment }}"</p>
                                                    @endif
                                                @else
                                                    <button type="button"
                                                        onclick="openInvoice('modal-review-{{ $item->id }}')"
                                                        class="mt-1 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-semibold transition">
                                                        ⭐ Beri Ulasan
                                                    </button>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            {{-- Total & Alamat --}}
                            <div class="text-right mt-3">
                                <p class="font-bold text-gray-800">
                                    Total: <span class="text-pink-500">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    Alamat: {{ $order->shipping_address }}
                                </p>
                            </div>

                            {{-- ==============================
                                 TOMBOL AKSI
                                 ============================== --}}
                            <div class="mt-4 flex flex-wrap gap-2 justify-end">

                                {{-- ===== AKSI PENJUAL (Terjual) ===== --}}
                                @if(!isset($type) || $type == 'sales')

                                    {{-- Pending: Konfirmasi + Batalkan --}}
                                    @if($order->status == 'pending')
                                        <form action="{{ route('orders.confirm', $order) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-xl transition">
                                                ✓ Konfirmasi Pesanan
                                            </button>
                                        </form>
                                        <form action="{{ route('orders.cancel', $order) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                            @csrf
                                            <button type="submit"
                                                class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-600 text-sm font-medium rounded-xl transition">
                                                ✕ Batalkan
                                            </button>
                                        </form>

                                    {{-- =============================================
                                         Processing: Tombol Detail Invoice + Kirim Barang
                                         (langsung kirim tanpa input resi)
                                         ============================================= --}}
                                    @elseif($order->status == 'processing')
                                        {{-- Tombol buka modal invoice --}}
                                        <button type="button"
                                            onclick="openInvoice('modal-invoice-{{ $order->id }}')"
                                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-xl transition flex items-center gap-1.5">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            Detail Invoice
                                        </button>

                                        {{-- Tombol kirim langsung, tanpa input nomor resi --}}
                                        <form action="{{ route('orders.ship', $order) }}" method="POST"
                                              onsubmit="return confirm('Konfirmasi barang sudah dikirim?')">
                                            @csrf
                                            <button type="submit"
                                                class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded-xl transition whitespace-nowrap">
                                                📦 Kirim Barang
                                            </button>
                                        </form>

                                    {{-- Shipped: status sudah dikirim --}}
                                    @elseif($order->status == 'shipped')
                                        <div class="flex items-center gap-2 text-sm text-gray-500 bg-purple-50 px-4 py-2 rounded-xl">
                                            🚚 Barang sudah dikirim
                                        </div>

                                    @endif

                                @endif

                                {{-- ===== AKSI PEMBELI (Dibeli) ===== --}}
                                @if(isset($type) && $type == 'purchases')
                                    @if($order->status == 'shipped')
                                        <div class="flex flex-wrap gap-2 items-center justify-end">
                                            <div class="text-sm text-gray-500 bg-purple-50 px-4 py-2 rounded-xl">
                                                🚚 Barang sudah dikirim
                                            </div>
                                            <form action="{{ route('orders.complete', $order) }}" method="POST"
                                                  onsubmit="return confirm('Konfirmasi pesanan sudah diterima?')">
                                                @csrf
                                                <button type="submit"
                                                    class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium rounded-xl transition">
                                                    ✓ Pesanan Diterima
                                                </button>
                                            </form>
                                        </div>
                                    @elseif($order->status == 'completed')
                                        <div class="text-sm text-green-600 bg-green-50 px-4 py-2 rounded-xl">
                                            ✓ Pesanan selesai & uang telah diterima penjual
                                        </div>
                                    @endif
                                @endif

                            </div>
                            {{-- END TOMBOL AKSI --}}

                        </div>

                        {{-- ==============================
                             MODAL INVOICE (per order)
                             ============================== --}}
                        @if((!isset($type) || $type == 'sales') && $order->status == 'processing')
                        <div id="modal-invoice-{{ $order->id }}"
                             class="fixed inset-0 z-50 hidden items-center justify-center p-4"
                             style="background: rgba(0,0,0,0.45);">
                            <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">

                                {{-- Header Modal --}}
                                <div class="flex justify-between items-center px-6 py-4 border-b border-gray-100">
                                    <h2 class="font-semibold text-gray-800 text-base">Invoice Pesanan</h2>
                                    <button onclick="closeInvoice('modal-invoice-{{ $order->id }}')"
                                            class="text-gray-400 hover:text-gray-600 transition">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                {{-- Body Invoice --}}
                                <div class="px-6 py-5 space-y-4">

                                    {{-- Branding --}}
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <p class="text-pink-500 font-bold text-lg">RE-LOVE</p>
                                            <p class="text-xs text-gray-400">Preloved Marketplace</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-xs text-gray-400">No. Invoice</p>
                                            <p class="font-semibold text-gray-800 text-sm">{{ $order->order_number }}</p>
                                            <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                        </div>
                                    </div>

                                    <hr class="border-dashed border-gray-200">

                                    {{-- Info Pembeli --}}
                                    <div class="bg-gray-50 rounded-xl px-4 py-3 space-y-1">
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Informasi Pembeli</p>
                                        <p class="text-sm font-semibold text-gray-800">{{ $order->user->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->shipping_address }}</p>
                                        @if($order->user->phone ?? false)
                                            <p class="text-xs text-gray-500">{{ $order->user->phone }}</p>
                                        @endif
                                    </div>

                                    {{-- Daftar Produk --}}
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Produk Dipesan</p>
                                        <div class="space-y-3">
                                            @foreach($order->items as $item)
                                                <div class="flex gap-3 items-center">
                                                    <img src="{{ asset('storage/' . ($item->product->images)[0]) }}"
                                                         alt="{{ $item->product->name }}"
                                                         class="w-12 h-12 object-cover rounded-lg flex-shrink-0">
                                                    <div class="flex-1">
                                                        <p class="text-sm font-semibold text-gray-800">{{ $item->product->name }}</p>
                                                        <p class="text-xs text-gray-500">Qty: {{ $item->quantity }}</p>
                                                    </div>
                                                    <p class="text-sm font-semibold text-gray-800">
                                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <hr class="border-dashed border-gray-200">

                                    {{-- Ringkasan Biaya --}}
                                    <div class="space-y-1.5 text-sm">
                                        <div class="flex justify-between text-gray-500">
                                            <span>Subtotal</span>
                                            <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between text-gray-500">
                                            <span>Ongkos kirim</span>
                                            <span>Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between font-bold text-gray-900 pt-1 border-t border-gray-100">
                                            <span>Total</span>
                                            <span class="text-pink-500">
                                                Rp {{ number_format(($order->total_amount) + ($order->shipping_cost ?? 0), 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Status Pembayaran --}}
                                    <div class="flex justify-between items-center bg-green-50 rounded-xl px-4 py-2.5">
                                        <span class="text-sm text-gray-600">Status Pembayaran</span>
                                        <span class="text-sm font-semibold text-green-600">✓ Lunas</span>
                                    </div>

                                </div>

                                {{-- Footer Modal --}}
                                <div class="px-6 py-4 border-t border-gray-100 flex justify-end gap-2">
                                    <button onclick="closeInvoice('modal-invoice-{{ $order->id }}')"
                                            class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 border border-gray-200 hover:border-gray-300 rounded-xl transition">
                                        Tutup
                                    </button>
                                </div>

                            </div>
                        </div>
                        @endif
                        {{-- END MODAL INVOICE --}}

                        {{-- ==============================
                             MODAL ULASAN (per item, Dibeli & Selesai)
                             ============================== --}}
                        @if(isset($type) && $type == 'purchases' && $order->status == 'completed')
                            @foreach($order->items as $item)
                                @if(!$item->review)
                                <div id="modal-review-{{ $item->id }}"
                                     class="fixed inset-0 z-50 hidden items-center justify-center p-4"
                                     style="background: rgba(0,0,0,0.45);">
                                    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">

                                        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-100">
                                            <h2 class="font-semibold text-gray-800 text-base">Beri Ulasan</h2>
                                            <button type="button" onclick="closeInvoice('modal-review-{{ $item->id }}')"
                                                    class="text-gray-400 hover:text-gray-600 transition">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        <form action="{{ route('reviews.store') }}" method="POST" class="px-6 py-5 space-y-4">
                                            @csrf
                                            <input type="hidden" name="order_item_id" value="{{ $item->id }}">

                                            <div class="flex items-center gap-3">
                                                <img src="{{ asset('storage/' . ($item->product->images)[0]) }}"
                                                     alt="{{ $item->product->name }}"
                                                     class="w-12 h-12 object-cover rounded-lg flex-shrink-0">
                                                <p class="text-sm font-semibold text-gray-800">{{ $item->product->name }}</p>
                                            </div>

                                            <div>
                                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">
                                                    Rating
                                                </label>
                                                <div class="star-rating">
                                                    @for($i = 5; $i >= 1; $i--)
                                                        <input type="radio" id="star{{ $i }}-{{ $item->id }}"
                                                               name="rating" value="{{ $i }}" required>
                                                        <label for="star{{ $i }}-{{ $item->id }}" title="{{ $i }}">★</label>
                                                    @endfor
                                                </div>
                                            </div>

                                            <div>
                                                <label for="comment-{{ $item->id }}"
                                                       class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">
                                                    Komentar (opsional)
                                                </label>
                                                <textarea id="comment-{{ $item->id }}" name="comment" rows="3" maxlength="1000"
                                                    class="w-full rounded-xl border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300"
                                                    placeholder="Ceritakan pengalamanmu dengan produk ini..."></textarea>
                                            </div>

                                            <div class="flex justify-end gap-2 pt-1">
                                                <button type="button" onclick="closeInvoice('modal-review-{{ $item->id }}')"
                                                        class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 border border-gray-200 hover:border-gray-300 rounded-xl transition">
                                                    Batal
                                                </button>
                                                <button type="submit"
                                                        class="px-4 py-2 text-sm font-semibold text-white bg-amber-500 hover:bg-amber-600 rounded-xl transition">
                                                    Kirim Ulasan
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                                @endif
                            @endforeach
                        @endif
                        {{-- END MODAL ULASAN --}}

                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $orders->links() }}
                </div>

            @endif
        </div>
    </div>
</div>

{{-- ==============================
     JAVASCRIPT: Buka / Tutup Modal
     ============================== --}}
<script>
    function openInvoice(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeInvoice(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }
    }

    // Klik backdrop untuk menutup modal
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('fixed') && e.target.classList.contains('inset-0')) {
            e.target.classList.add('hidden');
            e.target.classList.remove('flex');
            document.body.style.overflow = '';
        }
    });
</script>

@endsection