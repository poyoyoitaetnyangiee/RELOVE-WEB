@extends('v_layouts.app')

@section('title', 'Nego Saya —')

@section('content')

<div class="max-w-5xl mx-auto py-8 px-4">

    <h1 class="text-2xl font-bold mb-6">
        Nego Saya
    </h1>

    @forelse($negotiations as $nego)

        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden mb-6">

            <div class="flex flex-col lg:flex-row">

                {{-- ---- PRODUCT INFO ---- --}}
                <div class="flex-1 px-6 py-5">
                    <div class="flex gap-4">

                        {{-- Product Image --}}
                        <img src="{{ asset('storage/' . ($nego->product->images)[0]) }}"
                             alt="{{ $nego->product->name }}"
                             class="w-28 h-28 object-cover rounded-xl flex-shrink-0">

                        {{-- Product Detail --}}
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 leading-snug">
                                {{ $nego->product->name }}
                            </p>
                            <p class="text-gray-700 text-sm mt-1">
                                Rp {{ number_format($nego->product->price,0,',','.') }}
                            </p>
                            <p class="font-semibold text-pink-500 text-sm mt-1">
                                Harga Nego: Rp {{ number_format($nego->offer_price,0,',','.') }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- ---- STATUS + ACTION (mirip kolom Total/Checkout di cart) ---- --}}
                <div class="lg:w-64 flex-shrink-0 border-t lg:border-t-0 lg:border-l border-gray-100
                            px-6 py-5 flex flex-col justify-between gap-4">

                    <div>
                        @if($nego->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-medium">
                                ⏳ Pending
                            </span>
                        @elseif($nego->status == 'accepted')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                                ✅ Diterima
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                                ❌ Ditolak
                            </span>
                        @endif
                    </div>

                    @if($nego->status == 'accepted' && !$nego->is_checked_out)
    <a href="{{ route('negotiation.checkout.form', $nego->id) }}"
       class="block w-full text-center bg-gray-900 text-white py-3 rounded-xl text-sm font-semibold hover:bg-black transition-colors">
        Checkout Sekarang
    </a>
@endif
                </div>

            </div>

        </div>

    @empty

        {{-- ======== EMPTY STATE (samakan dengan Cart) ======== --}}
        <div class="flex flex-col items-center justify-center py-32 text-center">
            <div class="bg-gray-100 rounded-full p-6 mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586
                             a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <p class="font-semibold text-gray-800 text-base">Belum ada negosiasi</p>
            <p class="text-sm text-gray-400 mt-1">Tawaran nego kamu akan muncul di sini.</p>
        </div>

    @endforelse

</div>

@endsection