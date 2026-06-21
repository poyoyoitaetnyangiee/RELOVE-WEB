@extends('v_layouts.app')

@section('title', 'Pesan Nego —')

@section('content')

<div class="max-w-4xl mx-auto py-8 px-4">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">
            💬 Pesan Nego Masuk
        </h1>
    </div>

    @forelse($negos as $nego)

        <div class="bg-white border rounded-xl p-5 mb-4 shadow-sm">

            <div class="flex justify-between items-start">

                <div>

                    <h3 class="font-bold text-lg text-gray-800">
                        👤 {{ $nego->buyer->name }}
                    </h3>

                    <p class="text-gray-600 mt-1">
                        📦 Produk:
                        <span class="font-medium">
                            {{ $nego->product->name }}
                        </span>
                    </p>

                    <p class="text-gray-600 mt-1">
                        💰 Harga Produk:
                        Rp {{ number_format($nego->product->price,0,',','.') }}
                    </p>

                    <p class="text-gray-600 mt-1">
                        🤝 Harga Nego:
                        <span class="font-bold text-pink-600">
                            Rp {{ number_format($nego->offer_price,0,',','.') }}
                        </span>
                    </p>

                    <p class="text-gray-500 text-sm mt-2">
                        {{ $nego->created_at->diffForHumans() }}
                    </p>

                </div>

                <div>

                    @if($nego->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-medium">
                            ⏳ Menunggu
                        </span>
                    @elseif($nego->status == 'accepted')
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                            ✅ Diterima
                        </span>
                    @elseif($nego->status == 'rejected')
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                            ❌ Ditolak
                        </span>
                    @endif

                </div>

            </div>

            @if($nego->status == 'pending')

                <div class="flex gap-3 mt-5">

                    <form action="{{ route('negotiation.accept', $nego->id) }}"
                          method="POST">
                        @csrf

                        <button type="submit"
                                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium">
                            ✅ Terima
                        </button>

                    </form>

                    <form action="{{ route('negotiation.reject', $nego->id) }}"
                          method="POST">
                        @csrf

                        <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium">
                            ❌ Tolak
                        </button>

                    </form>

                </div>

            @endif

        </div>

    @empty

        {{-- ======== EMPTY STATE (samakan dengan Cart) ======== --}}
        <div class="flex flex-col items-center justify-center py-32 text-center">
            <div class="bg-gray-100 rounded-full p-6 mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 8l9 6 9-6M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z" />
                </svg>
            </div>
            <p class="font-semibold text-gray-800 text-base">Belum Ada Nego Masuk</p>
            <p class="text-sm text-gray-400 mt-1">Penawaran dari pembeli akan muncul di sini.</p>
        </div>

    @endforelse

</div>

@endsection