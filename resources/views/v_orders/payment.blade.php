@extends('v_layouts.app')

@section('title', 'Pembayaran  —')

@section('content')
<div class="max-w-lg mx-auto py-10">

    <div class="bg-white rounded-xl shadow p-8 text-center">

        <div class="mb-6">
            <div class="text-5xl mb-3">🛍️</div>
            <h1 class="text-2xl font-bold text-gray-800">Selesaikan Pembayaran</h1>
            <p class="text-gray-500 mt-1">Order: <span class="font-mono font-semibold text-pink-500">{{ $order->order_number }}</span></p>
        </div>

        <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left space-y-2">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal Produk</span>
                <span>Rp {{ number_format($order->total_amount - $order->shipping_cost, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm text-gray-600">
                <span>Ongkos Kirim ({{ $order->courier }})</span>
                <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-lg font-bold border-t pt-2 mt-2">
                <span>Total Bayar</span>
                <span class="text-pink-500">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($order->payment_status === 'paid')
            {{-- Sudah dibayar --}}
            <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 mb-4">
                ✅ Pembayaran sudah dikonfirmasi!
            </div>
            <a href="{{ route('orders.purchases') }}"
               class="block w-full bg-pink-500 hover:bg-pink-600 text-white py-3 rounded-lg font-semibold transition">
                Lihat Pesanan Saya
            </a>

        @elseif($order->payment_status === 'failed')
            {{-- Gagal / expired --}}
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-4">
                ❌ Pembayaran gagal atau kedaluwarsa.
            </div>
            <a href="{{ route('dashboard') }}"
               class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 rounded-lg font-semibold transition">
                Kembali ke Beranda
            </a>

        @else
            {{-- Belum bayar — tampilkan tombol Snap --}}
            @if($order->snap_token)
                <button id="pay-button"
                    class="w-full bg-pink-500 hover:bg-pink-600 text-white py-3 rounded-lg font-semibold transition">
                    💳 Bayar Sekarang
                </button>
                <p class="text-xs text-gray-400 mt-3">Anda akan diarahkan ke halaman pembayaran aman Midtrans</p>
            @else
                <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 rounded-lg px-4 py-3">
                    ⚠️ Gagal memuat token pembayaran. Silakan hubungi admin.
                    @if(session('midtrans_error'))
                        <p class="mt-2 text-xs font-mono text-left bg-yellow-100 rounded p-2 break-words">
                            {{ session('midtrans_error') }}
                        </p>
                    @endif
                </div>
            @endif
        @endif

    </div>
</div>

{{-- Midtrans Snap JS --}}
@if($order->snap_token && $order->payment_status !== 'paid')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ $clientKey }}"></script>
{{-- Untuk production, ganti URL di atas menjadi: https://app.midtrans.com/snap/snap.js --}}

<script>
    const snapToken = "{{ $order->snap_token }}";

    document.getElementById('pay-button').addEventListener('click', function () {
        window.snap.pay(snapToken, {
            onSuccess: function (result) {
                // Pembayaran sukses
                window.location.href = "{{ route('orders.purchases') }}?success=1";
            },
            onPending: function (result) {
                // Menunggu pembayaran (e.g. transfer bank)
                alert('Pembayaran pending. Silakan selesaikan pembayaran Anda.');
                window.location.href = "{{ route('orders.purchases') }}";
            },
            onError: function (result) {
                // Pembayaran gagal
                alert('Pembayaran gagal. Silakan coba lagi.');
            },
            onClose: function () {
                // User menutup popup tanpa bayar
                // Tidak perlu redirect, biarkan di halaman ini
            }
        });
    });
</script>
@endif

@endsection