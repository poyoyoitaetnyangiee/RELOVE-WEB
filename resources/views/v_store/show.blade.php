@extends('v_layouts.app')

@section('title', $user->store_name ?? $user->name)

@section('content')
<div class="max-w-6xl mx-auto px-4">

    {{-- PROFILE HEADER --}}
    <div class="py-10">

        <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">

            {{-- Avatar --}}
            <div class="flex-shrink-0">
                @if($user->avatar)
                    <img src="{{ Storage::url($user->avatar) }}"
                         class="w-36 h-36 rounded-full object-cover border"
                         alt="{{ $user->name }}">
                @else
                    <div class="w-36 h-36 rounded-full bg-pink-100 flex items-center justify-center text-5xl font-bold text-pink-500">
                        {{ strtoupper(substr($user->store_name ?? $user->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="flex-1 text-center md:text-left">

                <h1 class="text-3xl font-bold text-gray-900">
                    {{ $user->store_name ?? $user->name }}
                </h1>

                <p class="text-gray-500 text-lg mt-1">
                    {{ $user->name }}
                </p>

                {{-- Stats --}}
                <div class="flex justify-center md:justify-start gap-8 mt-4">

                    <div>
                        <span class="font-bold text-lg">
                            {{ $totalProducts }}
                        </span>
                        <span class="text-gray-500">
                            produk
                        </span>
                    </div>

                    <div>
                        <span class="font-bold text-lg">
                            {{ $totalSold }}
                        </span>
                        <span class="text-gray-500">
                            terjual
                        </span>
                    </div>

                    <div>
                        <span class="font-bold text-lg text-amber-500">
                            ★ {{ $totalReviews > 0 ? number_format($averageRating, 1) : '-' }}
                        </span>
                        <span class="text-gray-500">
                            ({{ $totalReviews }} ulasan)
                        </span>
                    </div>

                </div>

                {{-- Bio --}}
                @if($user->store_description)
                    <p class="mt-4 text-gray-700 max-w-xl">
                        {{ $user->store_description }}
                    </p>
                @endif

                {{-- Action --}}
                <div class="mt-6">

                    @auth

                        @if(Auth::id() == $user->id)

                            <div class="flex gap-3 justify-center md:justify-start">

                                <a href="{{ route('profile') }}"
                                   class="px-6 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 font-semibold">
                                    Edit Profil
                                </a>

                                <a href="{{ route('products.create') }}"
                                   class="px-6 py-3 rounded-xl bg-pink-500 text-white hover:bg-pink-600 font-semibold">
                                    Tambah Produk
                                </a>

                            </div>

                        @else

                            <button
                                class="mt-2 px-8 py-3 rounded-xl bg-pink-500 text-white font-semibold hover:bg-pink-600">
                                Follow
                            </button>

                        @endif

                    @endauth

                </div>

            </div>

        </div>

    </div>

    {{-- TABS --}}
    <div class="border-b mb-8">

        <div class="flex gap-8">

            <button type="button" id="tab-btn-shop" onclick="switchStoreTab('shop')"
                    class="pb-3 border-b-2 border-black font-semibold">
                Shop
            </button>

            <button type="button" id="tab-btn-reviews" onclick="switchStoreTab('reviews')"
                    class="pb-3 border-b-2 border-transparent text-gray-500 font-semibold">
                Ulasan ({{ $totalReviews }})
            </button>

        </div>

    </div>

    {{-- TAB: SHOP --}}
    <div id="tab-content-shop">
    @if($products->count())

        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">

            @foreach($products as $product)

                @php
                    $images = is_string($product->images)
                        ? json_decode($product->images, true)
                        : $product->images;

                    $image = !empty($images)
                        ? asset('storage/' . $images[0])
                        : 'https://via.placeholder.com/400x500';
                @endphp

                <a href="{{ route('products.show', $product) }}"
                   class="group">

                    <div class="aspect-[4/5] overflow-hidden rounded-xl bg-gray-100">

                        <img src="{{ $image }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                    </div>

                    <div class="mt-2">

                        @if($product->brand)
                            <p class="text-xs text-gray-500">
                                {{ $product->brand }}
                            </p>
                        @endif

                        <h3 class="text-sm font-medium text-gray-800 line-clamp-2">
                            {{ $product->name }}
                        </h3>

                        <p class="font-bold mt-1 text-gray-900">
                            Rp {{ number_format($product->price,0,',','.') }}
                        </p>

                    </div>

                </a>

            @endforeach

        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>

    @else

        <div class="text-center py-20">

            <div class="text-7xl mb-4">
                👀
            </div>

            <h3 class="text-xl font-semibold text-gray-700">
                Belum ada item
            </h3>

            <p class="text-gray-500 mt-2">
                Toko ini belum memiliki produk.
            </p>

        </div>

    @endif

    </div>
    {{-- END TAB: SHOP --}}

    {{-- TAB: ULASAN --}}
    <div id="tab-content-reviews" class="hidden">

        @if($reviews->count())

            <div class="space-y-6 max-w-3xl">

                @foreach($reviews as $review)
                    <div class="flex gap-4 pb-6 border-b border-gray-100 last:border-0">

                        {{-- Avatar pengulas --}}
                        <div class="flex-shrink-0">
                            @if($review->user?->avatar)
                                <img src="{{ Storage::url($review->user->avatar) }}"
                                     class="w-10 h-10 rounded-full object-cover"
                                     alt="{{ $review->user->name }}">
                            @else
                                <div class="w-10 h-10 rounded-full bg-pink-100 flex items-center justify-center text-sm font-bold text-pink-500">
                                    {{ strtoupper(substr($review->user->name ?? '?', 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <div class="flex items-center justify-between flex-wrap gap-1">
                                <p class="font-semibold text-gray-800 text-sm">
                                    {{ $review->user->name ?? 'Pengguna' }}
                                </p>
                                <p class="text-xs text-gray-400">
                                    {{ $review->created_at->format('d M Y') }}
                                </p>
                            </div>

                            <div class="flex items-center gap-1 mt-1 text-amber-500 text-sm">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="{{ $i > $review->rating ? 'text-gray-200' : '' }}">★</span>
                                @endfor
                            </div>

                            @if($review->comment)
                                <p class="text-sm text-gray-600 mt-2">
                                    {{ $review->comment }}
                                </p>
                            @endif

                            @if($review->product)
                                <p class="text-xs text-gray-400 mt-2">
                                    Produk: {{ $review->product->name }}
                                </p>
                            @endif
                        </div>

                    </div>
                @endforeach

            </div>

            <div class="mt-10 max-w-3xl">
                {{ $reviews->links() }}
            </div>

        @else

            <div class="text-center py-20">

                <div class="text-7xl mb-4">
                    ⭐
                </div>

                <h3 class="text-xl font-semibold text-gray-700">
                    Belum ada ulasan
                </h3>

                <p class="text-gray-500 mt-2">
                    Toko ini belum punya ulasan dari pembeli.
                </p>

            </div>

        @endif

    </div>
    {{-- END TAB: ULASAN --}}

</div>

<script>
    function switchStoreTab(tab) {
        const shopContent    = document.getElementById('tab-content-shop');
        const reviewsContent = document.getElementById('tab-content-reviews');
        const shopBtn        = document.getElementById('tab-btn-shop');
        const reviewsBtn     = document.getElementById('tab-btn-reviews');

        const active   = 'border-b-2 border-black font-semibold';
        const inactive = 'border-b-2 border-transparent text-gray-500 font-semibold';

        if (tab === 'reviews') {
            shopContent.classList.add('hidden');
            reviewsContent.classList.remove('hidden');
            shopBtn.className = 'pb-3 ' + inactive;
            reviewsBtn.className = 'pb-3 ' + active;
        } else {
            reviewsContent.classList.add('hidden');
            shopContent.classList.remove('hidden');
            reviewsBtn.className = 'pb-3 ' + inactive;
            shopBtn.className = 'pb-3 ' + active;
        }
    }
</script>
@endsection