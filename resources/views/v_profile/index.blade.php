@extends('v_layouts.app')

@section('title', 'Profil Saya —')

@section('content')

{{-- Select2 CSS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container { width: 100% !important; }
    .select2-selection--single {
        height: 42px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 0.5rem !important;
        padding: 6px 12px !important;
    }
    .select2-selection__arrow { height: 42px !important; }
    .select2-selection__rendered { line-height: 28px !important; color: #374151 !important; }
    .select2-container--default .select2-selection--single:focus,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #ec4899 !important;
        outline: none !important;
    }
</style>

<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Profil Saya</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-pink-500 to-green-500 p-6 text-white">
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 rounded-full bg-white flex items-center justify-center overflow-hidden">
                    @if($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" class="w-20 h-20 rounded-full object-cover">
                    @else
                        <i class="fas fa-user text-4xl text-pink-500"></i>
                    @endif
                </div>
                <div>
                    {{-- Nama toko sebagai judul utama --}}
                    <h2 class="text-2xl font-bold">
                        {{ $user->store_name ?? $user->name }}
                    </h2>
                    
                </div>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            {{-- ── SECTION: INFO DASAR ── --}}
            <h3 class="text-base font-semibold text-gray-700 mb-4 pb-2 border-b">Informasi Dasar</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Nama Lengkap --}}
                <div>
                    <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-gray-700 mb-2">Email</label>
                    <input type="email" value="{{ $user->email }}" disabled
                           class="w-full px-4 py-2 border rounded-lg bg-gray-100">
                </div>

                {{-- Telepon --}}
                <div>
                    <label class="block text-gray-700 mb-2">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                </div>

                {{-- Foto Profil --}}
                <div class="md:col-span-2">
                    <label class="block text-gray-700 mb-2">Foto Profil</label>
                    <input type="file" name="avatar" accept="image/*"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                </div>

            </div>

            {{-- ── SECTION: INFO TOKO ── --}}
            @if($user->is_seller || $user->role == 'both' || $user->role == 'seller')
            <h3 class="text-base font-semibold text-gray-700 mt-8 mb-4 pb-2 border-b">Informasi Toko</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Nama Toko --}}
                <div>
                    <label class="block text-gray-700 mb-2">
                        Nama Toko
                        <span class="text-xs text-pink-500 font-normal ml-1">(tampil sebagai judul profil toko)</span>
                    </label>
                    <input type="text" name="store_name" value="{{ old('store_name', $user->store_name) }}"
                           placeholder="contoh: Toko Preloved Kece"
                           class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">
                </div>

                {{-- Placeholder kolom ke-2 agar grid tetap rapi --}}
                <div></div>

                {{-- Deskripsi Toko --}}
                <div class="md:col-span-2">
                    <label class="block text-gray-700 mb-2">
                        Deskripsi Toko
                        <span class="text-xs text-gray-400 font-normal ml-1">(tampil di halaman profil publik toko Anda)</span>
                    </label>
                    <textarea name="store_description" rows="3"
                              placeholder="Ceritakan tentang toko kamu, jenis barang yang dijual, dll..."
                              class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">{{ old('store_description', $user->store_description) }}</textarea>
                </div>

            </div>
            @endif

            {{-- ── SECTION: ALAMAT ── --}}
            <h3 class="text-base font-semibold text-gray-700 mt-8 mb-4 pb-2 border-b">Alamat</h3>

            <div class="grid grid-cols-1 gap-6">

                {{-- Alamat --}}
                <div>
                    <label class="block text-gray-700 mb-2">Alamat Lengkap</label>
                    <textarea name="address" rows="3"
                              class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-pink-500">{{ old('address', $user->address) }}</textarea>
                </div>

                {{-- Kota (RajaOngkir) --}}
                <div>
                    <label class="block text-gray-700 mb-2">
                        Kota
                        @if($user->is_seller)
                            <span class="text-xs text-pink-500 font-normal ml-1">
                                (digunakan sebagai kota asal pengiriman toko Anda)
                            </span>
                        @endif
                    </label>

                    @if($user->rajaongkir_city_label)
                        <div class="mb-2 text-sm text-gray-500 flex items-center gap-2">
                            <span class="bg-pink-50 text-pink-600 px-3 py-1 rounded-full border border-pink-200">
                                📍 {{ $user->rajaongkir_city_label }}
                            </span>
                            <span class="text-gray-400">— ketik di bawah untuk mengubah</span>
                        </div>
                    @endif

                    <select id="citySelect" class="w-full border rounded-lg mt-1"></select>

                    <input type="hidden" name="rajaongkir_city_id"    id="rajaongkir_city_id"    value="{{ old('rajaongkir_city_id', $user->rajaongkir_city_id) }}">
                    <input type="hidden" name="rajaongkir_city_label" id="rajaongkir_city_label" value="{{ old('rajaongkir_city_label', $user->rajaongkir_city_label) }}">

                    <p class="text-xs text-gray-400 mt-1">Ketik minimal 2 huruf nama kecamatan atau kota Anda</p>
                </div>

            </div>

            {{-- Tombol Simpan --}}
            <div class="mt-8">
                <button type="submit" class="btn-primary text-white px-6 py-2 rounded-lg">
                    Update Profil
                </button>
            </div>

        </form>
    </div>
</div>

{{-- JS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $('#citySelect').select2({
        placeholder: 'Ketik nama kecamatan/kota...',
        minimumInputLength: 2,
        ajax: {
            url: '/ongkir/get-destination',
            dataType: 'json',
            delay: 400,
            data: params => ({ search: params.term }),
            processResults: function(data) {
                if (!data.data) return { results: [] };
                return {
                    results: data.data.slice(0, 10).map(item => ({
                        id: item.id,
                        text: item.label
                    }))
                };
            }
        }
    });

    $('#citySelect').on('select2:select', function(e) {
        $('#rajaongkir_city_id').val(e.params.data.id);
        $('#rajaongkir_city_label').val(e.params.data.text);
    });
</script>

@endsection