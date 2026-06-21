@extends('v_layouts.app')

@section('title', 'Wallet —')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    {{-- Kartu Saldo --}}
    <div class="bg-gradient-to-br from-pink-500 to-rose-400 rounded-2xl p-6 text-white shadow-lg mb-6">
        <div class="flex items-center gap-2 mb-1">
            <svg class="w-5 h-5 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
            <p class="text-sm font-medium opacity-80">Saldo Wallet</p>
        </div>
        <p class="text-3xl font-bold tracking-tight">
            Rp {{ number_format($wallet->balance, 0, ',', '.') }}
        </p>
        <p class="text-xs mt-3 opacity-70">
            {{ auth()->user()->name }} &bull; {{ auth()->user()->email }}
        </p>
    </div>

    {{-- Riwayat Transaksi --}}
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Riwayat Transaksi</h2>
        </div>

        @if($transactions->isEmpty())
            <div class="flex flex-col items-center justify-center py-20 text-center px-6">
                <div class="bg-gray-100 rounded-full p-5 mb-4">
                    <svg class="w-9 h-9 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <p class="font-semibold text-gray-800">Belum ada transaksi</p>
                <p class="text-sm text-gray-400 mt-1">Saldo masuk setelah pembeli konfirmasi pesanan diterima</p>
            </div>

        @else
            <div class="divide-y divide-gray-100">
                @foreach($transactions as $trx)
                    <div class="flex items-center justify-between px-5 py-4">

                        {{-- Icon + Info --}}
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0
                                {{ $trx->type === 'credit' ? 'bg-green-100' : 'bg-red-100' }}">
                                @if($trx->type === 'credit')
                                    <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                                    </svg>
                                @endif
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $trx->description ?? 'Transaksi' }}
                                </p>
                                @if($trx->order)
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        {{ $trx->order->order_number }}
                                    </p>
                                @endif
                                <p class="text-xs text-gray-400">
                                    {{ $trx->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>

                        {{-- Jumlah --}}
                        <p class="text-sm font-bold
                            {{ $trx->type === 'credit' ? 'text-green-600' : 'text-red-500' }}">
                            {{ $trx->type === 'credit' ? '+' : '-' }}
                            Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </p>

                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="px-5 py-4 border-t border-gray-100">
                {{ $transactions->links() }}
            </div>

        @endif
    </div>

</div>
@endsection