@extends('v_layouts.app')

@section('title', 'Keranjangmu —')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">
            Keranjang Saya
        </h1>
    </div>

    @if($cartItems->isEmpty())
        {{-- ======== EMPTY STATE ======== --}}
        <div class="flex flex-col items-center justify-center py-32 text-center">
            <div class="bg-gray-100 rounded-full p-6 mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 6h13M7 13l-1.5-4
                             M10 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                </svg>
            </div>
            <p class="font-semibold text-gray-800 text-base">Keranjang belanja kamu kosong nih</p>
            <p class="text-sm text-gray-400 mt-1">Yuk mulai belanja!</p>
            <a href="{{ route('explore') }}"
               class="mt-5 px-6 py-2.5 bg-gray-900 text-white rounded-full text-sm font-medium hover:bg-black transition-colors">
                Mulai Belanja
            </a>
        </div>

    @else
        {{-- ======== GROUP ITEM PER SELLER ======== --}}
        @php
            $grouped = $cartItems->groupBy(fn($item) => $item->product->user_id);
        @endphp

        <div class="space-y-6">
            @foreach($grouped as $sellerId => $items)
                @php
                    $seller      = $items->first()->product->user;
                    $sellerTotal = $items->sum(fn($i) => $i->product->price * $i->quantity);
                    $itemCount   = $items->count();
                @endphp

                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                    {{-- ---- SELLER HEADER ---- --}}
                    <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-100">
                        {{-- Avatar --}}
                        <div class="relative flex-shrink-0">
                            @if(!empty($seller->avatar))
                                <img src="{{ asset('storage/' . $seller->avatar) }}"
                                     alt="{{ $seller->name }}"
                                     class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center
                                            text-gray-600 font-semibold text-sm select-none">
                                    {{ strtoupper(substr($seller->name, 0, 1)) }}
                                </div>
                            @endif
                            {{-- Online dot --}}
                            <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></span>
                        </div>

                        {{-- Seller name + status --}}
                        <div>
                            <p class="font-semibold text-gray-900 text-sm leading-tight">{{ $seller->name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">Baru aktif</p>
                        </div>
                    </div>

                    {{-- ---- ITEMS + CHECKOUT ROW ---- --}}
                    <div class="flex flex-col lg:flex-row">

                        {{-- Item List --}}
                        <div class="flex-1 divide-y divide-gray-50">
                            @foreach($items as $item)
                                <div class="flex gap-4 px-6 py-4">

                                    {{-- Product Image --}}
                                    <img src="{{ asset('storage/' . ($item->product->images)[0]) }}"
                                         alt="{{ $item->product->name }}"
                                         class="w-28 h-28 object-cover rounded-xl flex-shrink-0">

                                    {{-- Product Info --}}
                                    <div class="flex-1 min-w-0">
                                        <p class="font-semibold text-gray-800 leading-snug">{{ $item->product->name }}</p>
                                        <p class="text-gray-700 text-sm mt-1">
                                            Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                        </p>

                                        @if(!empty($item->product->size))
                                            <p class="text-gray-500 text-sm mt-0.5">{{ $item->product->size }}</p>
                                        @endif

                                        {{-- Trash / Delete --}}
                                        <form action="{{ route('cart.remove', $item) }}" method="POST" class="mt-3">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-gray-400 hover:text-red-400 transition-colors"
                                                    title="Hapus dari keranjang">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                     stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                                             a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6
                                                             m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- ---- TOTAL + CHECKOUT (per seller) ---- --}}
                        <div class="lg:w-64 flex-shrink-0 border-t lg:border-t-0 lg:border-l border-gray-100
                                    px-6 py-5 flex flex-col justify-between gap-4">
                            <div>
                                <div class="flex justify-between items-start">
                                    <span class="text-gray-700 font-medium text-sm">Total</span>
                                    <span class="font-bold text-gray-900 text-sm">
                                        Rp {{ number_format($sellerTotal, 0, ',', '.') }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">Ongkir dihitung pas checkout</p>
                            </div>

                            <a href="{{ route('checkout.show', ['seller_id' => $sellerId]) }}"
                               class="block w-full text-center bg-gray-900 text-white py-3 rounded-xl
                                      text-sm font-semibold hover:bg-black transition-colors">
                                Checkout {{ $itemCount }} item
                            </a>
                        </div>

                    </div>{{-- /items + checkout row --}}
                </div>{{-- /seller card --}}

            @endforeach
        </div>{{-- /space-y-6 --}}

    @endif
</div>
@endsection