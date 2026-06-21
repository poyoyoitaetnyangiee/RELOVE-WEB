@extends('v_layouts.app')

@section('title', 'Alamat Penjemputan —')

@section('content')

<div class="max-w-2xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">
        Alamat Penjemputan
    </h1>

    <div class="bg-white p-6 rounded-lg shadow">

        <form action="{{ route('seller.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Nama Penerima
                </label>

                <input
                    type="text"
                    value="{{ auth()->user()->name }}"
                    readonly
                    class="w-full border rounded-lg px-4 py-2 bg-gray-100">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Nomor Telepon
                </label>

                <input
                    type="text"
                    name="phone"
                    required
                    value="{{ old('phone', auth()->user()->phone) }}"
                    class="w-full border rounded-lg px-4 py-2">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Kota
                </label>

                <input
                    type="text"
                    name="city"
                    required
                    value="{{ old('city', auth()->user()->city) }}"
                    class="w-full border rounded-lg px-4 py-2">
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Alamat Lengkap
                </label>

                <textarea
                    name="address"
                    required
                    rows="4"
                    class="w-full border rounded-lg px-4 py-2">{{ old('address', auth()->user()->address) }}</textarea>
            </div>

            <button
                type="submit"
                class="bg-pink-500 text-white px-6 py-2 rounded-lg">
                Simpan Alamat
            </button>

        </form>

    </div>

</div>

@endsection