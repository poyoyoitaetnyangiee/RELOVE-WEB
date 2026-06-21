@extends('v_layouts.app')

@section('title', 'Produk Saya —')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold mb-2 text-gray-800">Produk Saya</h1>
    <p class="text-sm text-gray-500 mb-6">Daftar seluruh produk yang kamu jual.</p>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($products->isEmpty())
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Anda belum memiliki produk</p>
            <a href="{{ route('products.create') }}" class="btn-primary inline-block text-white px-6 py-2 rounded-lg mt-4">
                Jual Produk Sekarang
            </a>
        </div>
    @else
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Dilihat</th>
                        <th class="px-5 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($products as $product)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/' . $product->images[0]) }}"
                                         alt="{{ $product->name }}"
                                         class="w-12 h-12 object-cover rounded-lg flex-shrink-0">
                                    <div>
                                        <p class="font-semibold text-gray-800 leading-tight">{{ $product->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-bold text-pink-500">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    @if($product->status == 'available') bg-green-100 text-green-700
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ $product->status == 'available' ? 'AVAILABLE' : 'SOLD' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-gray-500">
                                {{ $product->views }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            onclick="openEditPriceModal({{ $product->id }}, {{ $product->price }})"
                                            class="text-xs font-medium px-3 py-1.5 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                                         Edit Harga
                                    </button>
                                    <button type="button"
                                            onclick="openDeleteModal({{ $product->id }}, '{{ addslashes($product->name) }}')"
                                            class="text-xs font-medium px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition">
                                         Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    @endif
</div>

{{-- Modal: Edit Harga --}}
<div id="editPriceModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Edit Harga Produk</h2>
        <form id="editPriceForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="price_only" value="1">

            <label class="block text-sm text-gray-600 mb-1">Harga Baru (Rp)</label>
            <input type="number" name="price" id="editPriceInput" min="1000" step="500" required
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-pink-400">

            <div class="flex gap-3">
                <button type="button" onclick="closeEditPriceModal()"
                        class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 px-4 py-2 rounded-lg btn-primary text-white font-medium">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Konfirmasi Hapus --}}
<div id="deleteModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-sm p-6 text-center">
        <i class="fas fa-triangle-exclamation text-4xl text-red-500 mb-3"></i>
        <h2 class="text-lg font-bold text-gray-800 mb-2">Hapus Produk?</h2>
        <p class="text-gray-500 text-sm mb-5">
            Produk "<span id="deleteProductName" class="font-medium text-gray-700"></span>" akan dihapus permanen dan tidak dapat dikembalikan.
        </p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteModal()"
                        class="flex-1 px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 px-4 py-2 rounded-lg bg-red-500 text-white font-medium hover:bg-red-600">
                    Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditPriceModal(productId, currentPrice) {
        const form = document.getElementById('editPriceForm');
        form.action = `/products/${productId}`;
        document.getElementById('editPriceInput').value = currentPrice;
        const modal = document.getElementById('editPriceModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditPriceModal() {
        const modal = document.getElementById('editPriceModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openDeleteModal(productId, productName) {
        const form = document.getElementById('deleteForm');
        form.action = `/products/${productId}`;
        document.getElementById('deleteProductName').textContent = productName;
        const modal = document.getElementById('deleteModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('editPriceModal').addEventListener('click', function (e) {
        if (e.target === this) closeEditPriceModal();
    });
    document.getElementById('deleteModal').addEventListener('click', function (e) {
        if (e.target === this) closeDeleteModal();
    });
</script>
@endsection