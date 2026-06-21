@extends('v_layouts.app')

@section('title','Checkout —')

@section('content')

{{-- Select2 CSS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container { width: 100% !important; }
    .select2-selection--single {
        height: 46px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 0.5rem !important;
        padding: 8px 12px !important;
    }
    .select2-selection__arrow { height: 46px !important; }
    .select2-selection__rendered { line-height: 28px !important; color: #111827 !important; }

    /* Modal backdrop */
    #paymentModal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }
    #paymentModal.show { display: flex; }
    .modal-box {
        background: #fff;
        border-radius: 1rem;
        padding: 2rem;
        width: 100%;
        max-width: 480px;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
    }
    .close-modal {
        position: absolute;
        top: 1rem; right: 1rem;
        background: none; border: none;
        font-size: 1.25rem; color: #9ca3af;
        cursor: pointer;
    }
    .close-modal:hover { color: #374151; }
    .order-code-badge {
        display: inline-block;
        background: #ec4899;
        color: white;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 6px;
        letter-spacing: 0.05em;
        margin-bottom: 0.75rem;
    }
    .pm-badge {
        display: inline-block;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 3px 10px;
        font-size: 0.7rem;
        color: #6b7280;
        margin: 2px;
    }
</style>

<div class="max-w-4xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">Checkout</h1>

    {{-- Pesan error validasi --}}
    @if ($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3">
            <p class="font-semibold mb-1">⚠️ Periksa kembali data Anda:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
        @csrf
        <input type="hidden" name="seller_id" value="{{ $seller_id }}">
        <input type="hidden" name="origin" id="origin" value="{{ $sellerCityId }}">
        <input type="hidden" name="shipping_address" value="{{ auth()->user()->address }}">
        <input type="hidden" name="shipping_service" id="selectedService">
        <input type="hidden" name="shipping_cost"    id="selectedCost">
        <input type="hidden" name="payment_method" value="midtrans">
        <input type="hidden" name="negotiation_id" value="{{ $negotiationId ?? '' }}">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- KIRI: Produk + Ongkir --}}
            <div class="md:col-span-2 space-y-4">

                {{-- Kartu Produk --}}
                <div class="bg-white rounded-xl shadow p-5">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Produk</p>
                    @foreach($carts as $cart)
                        <div class="flex gap-4 {{ !$loop->last ? 'border-b pb-4 mb-4' : '' }}">
                            {{-- Foto produk --}}
                            <div class="flex-shrink-0">
                                @if(!empty($cart->product->images))
                                    <img src="{{ asset('storage/' . $cart->product->images[0]) }}"
                                         alt="{{ $cart->product->name }}"
                                         class="w-20 h-20 object-cover rounded-lg border border-gray-100">
                                @else
                                    <div class="w-20 h-20 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center text-gray-300 text-3xl">
                                        👗
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h2 class="font-semibold text-gray-900 truncate" data-produk-nama="{{ $cart->product->name }}">{{ $cart->product->name }}</h2>
                                <p class="text-sm text-gray-400 mt-0.5">Toko: {{ $cart->product->user->name }}</p>
                                <p class="text-sm text-gray-400">Qty: {{ $cart->quantity }}</p>
                            </div>
                            <div class="font-bold text-pink-500 whitespace-nowrap">
                                Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Kartu Pengiriman --}}
                <div class="bg-white rounded-xl shadow p-5">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Pengiriman</p>

                    @if(!$sellerCityId)
                        <div class="mb-4 bg-yellow-50 border border-yellow-200 text-yellow-700 rounded-lg px-4 py-3 text-sm">
                            ⚠️ Penjual belum mengatur kota asal pengiriman. Ongkos kirim tidak dapat dihitung otomatis.
                        </div>
                    @endif

                    {{-- Kota Tujuan --}}
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kota Tujuan</label>

                        @if(auth()->user()->rajaongkir_city_label)
                            <div class="flex items-center gap-2 mb-2">
                                <span class="bg-pink-50 text-pink-600 px-3 py-1 rounded-full border border-pink-200 text-xs">
                                    📍 {{ auth()->user()->rajaongkir_city_label }}
                                </span>
                                <button type="button" onclick="gantiKota()" class="text-xs text-blue-500 underline">Ganti</button>
                            </div>
                            <input type="hidden" name="destination" id="destinationId" value="{{ auth()->user()->rajaongkir_city_id }}">
                            <div id="kotaSelectWrapper" class="hidden">
                                <select id="destinationSelect" class="w-full border rounded-lg p-3"></select>
                            </div>
                        @else
                            <select id="destinationSelect" class="w-full border rounded-lg p-3"></select>
                            <input type="hidden" name="destination" id="destinationId">
                        @endif

                        <p class="text-xs text-gray-400 mt-1">Ketik minimal 2 huruf nama kecamatan/kota tujuan</p>
                    </div>

                    {{-- Kurir & Berat --}}
                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kurir</label>
                            <select name="courier" id="courierSelect"
                                class="w-full border rounded-lg p-3 focus:outline-none focus:border-pink-500" required>
                                <option value="">-- Pilih Kurir --</option>
                                <option value="jne">JNE</option>
                                <option value="jnt">J&T Express</option>
                                <option value="sicepat">SiCepat</option>
                                <option value="tiki">TIKI</option>
                                <option value="pos">POS Indonesia</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Berat Paket (gram)</label>
                            <input type="number" id="weightInput" value="{{ $totalWeight ?? 1000 }}"
                                class="w-full border rounded-lg p-3 focus:outline-none focus:border-pink-500" min="1">
                        </div>
                    </div>

                    {{-- Tombol Cek Ongkir --}}
                    <button type="button" id="btnCekOngkir" {{ !$sellerCityId ? 'disabled' : '' }}
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-5 py-2 rounded-lg transition disabled:opacity-40 disabled:cursor-not-allowed text-sm">
                        🔍 Cek Ongkir
                    </button>

                    <div id="ongkirLoading" class="hidden mt-3 text-sm text-gray-400">⏳ Menghitung ongkir...</div>

                    {{-- Pilihan Layanan --}}
                    <div id="ongkirOptions" class="hidden mt-4 border rounded-lg p-4 bg-gray-50">
                        <p class="font-semibold text-sm mb-3 text-gray-700">Pilih Layanan Pengiriman:</p>
                        <div id="ongkirList" class="space-y-2"></div>
                    </div>
                </div>

            </div>

            {{-- KANAN: Ringkasan & Tombol --}}
            <div class="md:col-span-1">
                <div class="bg-white rounded-xl shadow p-5 sticky top-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4">Ringkasan</p>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Ongkos Kirim</span>
                            <span id="displayOngkir" class="text-gray-400">Belum dipilih</span>
                        </div>
                        <div class="flex justify-between font-bold text-base border-t pt-3 mt-2">
                            <span>Total Bayar</span>
                            <span id="displayTotal" class="text-pink-500">
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <p id="warningOngkir" class="text-xs text-center text-red-400 mt-3">
                        ⚠️ Pilih layanan pengiriman dulu.
                    </p>

                    <button type="button" id="btnSelesaikan" disabled
                        onclick="bukaModal()"
                        class="w-full bg-pink-500 hover:bg-pink-600 text-white py-3 rounded-lg mt-4 font-semibold transition disabled:opacity-40 disabled:cursor-not-allowed">
                        Selesaikan Pesanan →
                    </button>

                    <p class="text-xs text-center text-gray-400 mt-2">
                        🔒 Pembayaran aman via Midtrans
                    </p>
                </div>
            </div>

        </div>
    </form>
</div>

{{-- ===== MODAL PEMBAYARAN ===== --}}
<div id="paymentModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box">
        <button class="close-modal" onclick="tutupModal()" aria-label="Tutup">✕</button>

        {{-- Banner sukses --}}
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-2.5 text-sm flex items-center gap-2 mb-4">
            ✅ Pesanan berhasil dibuat! Silakan selesaikan pembayaran.
        </div>

        {{-- Kode pesanan --}}
        <div class="order-code-badge" id="modalOrderCode">PSN-...</div>

        <h2 id="modalTitle" class="text-xl font-bold text-gray-900 mb-0.5">Selesaikan Pembayaran</h2>
        <p class="text-sm text-gray-400 mb-5">Pilih metode pembayaran yang paling nyaman untuk Anda.</p>

        {{-- Detail pesanan --}}
        <div class="border rounded-lg divide-y text-sm mb-5">
            <div class="flex justify-between px-4 py-2.5">
                <span class="text-gray-500">Produk</span>
                <span class="font-medium text-gray-800 text-right max-w-[200px]" id="modalProduk">—</span>
            </div>
            <div class="flex justify-between px-4 py-2.5">
                <span class="text-gray-500">Toko</span>
                <span class="font-medium text-gray-800" id="modalToko">—</span>
            </div>
            <div class="flex justify-between px-4 py-2.5">
                <span class="text-gray-500">Kurir</span>
                <span class="font-medium text-gray-800" id="modalKurir">—</span>
            </div>
            <div class="flex justify-between px-4 py-2.5">
                <span class="text-gray-500">Ongkos Kirim</span>
                <span class="font-medium text-gray-800" id="modalOngkir">—</span>
            </div>
            <div class="flex justify-between px-4 py-3 bg-gray-50 rounded-b-lg">
                <span class="font-bold text-gray-900">Total Pembayaran</span>
                <span class="font-bold text-pink-500 text-base" id="modalTotal">—</span>
            </div>
        </div>

        {{-- Tombol bayar (submit form) --}}
        <button type="button" onclick="submitPembayaran()"
            class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-semibold transition flex items-center justify-center gap-2">
            💳 Bayar Sekarang
        </button>

        <p class="text-center text-xs text-gray-400 mt-2">
            🔒 Pembayaran dijamin aman oleh <strong>Midtrans</strong>
        </p>

        <div class="flex flex-wrap justify-center mt-3">
            <span class="pm-badge">Transfer Bank</span>
            <span class="pm-badge">E-Wallet</span>
            <span class="pm-badge">QRIS</span>
            <span class="pm-badge">Kartu Kredit</span>
            <span class="pm-badge">Minimarket</span>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
    const subtotal = {{ $subtotal }};

    // ── Select2 ──────────────────────────────────────────────
    function initSelect2() {
        $('#destinationSelect').select2({
            placeholder: 'Ketik nama kecamatan/kota tujuan...',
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
        $('#destinationSelect').on('select2:select', function(e) {
            $('#destinationId').val(e.params.data.id);
            resetOngkir();
        });
    }
    initSelect2();

    function gantiKota() {
        $('#kotaSelectWrapper').removeClass('hidden');
        $('#destinationId').val('');
        resetOngkir();
        initSelect2();
    }

    // ── Cek Ongkir ───────────────────────────────────────────
    $('#btnCekOngkir').click(function() {
        const origin      = $('#origin').val();
        const destination = $('#destinationId').val();
        const weight      = $('#weightInput').val();
        const courier     = $('#courierSelect').val();

        if (!destination) { alert('Pilih kota tujuan terlebih dahulu.'); return; }
        if (!courier)     { alert('Pilih kurir terlebih dahulu.'); return; }
        if (!weight || weight < 1) { alert('Masukkan berat paket.'); return; }

        $('#ongkirLoading').removeClass('hidden');
        $('#ongkirOptions').addClass('hidden');
        resetOngkir();

        $.ajax({
            url: '/ongkir/calculate',
            method: 'POST',
            data: `origin=${origin}&destination=${destination}&weight=${weight}&courier=${courier}&price=lowest`,
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                $('#ongkirLoading').addClass('hidden');
                if (response.data && response.data.length > 0) {
                    let html = '';
                    response.data.forEach(service => {
                        html += `
                            <label class="flex items-center justify-between border rounded-lg px-4 py-3 cursor-pointer hover:bg-white transition bg-white shadow-sm">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="shipping_option" value="${service.service}"
                                        data-cost="${service.cost}"
                                        data-label="${service.service} - ${service.description}"
                                        onchange="selectOngkir(this)" class="accent-pink-500">
                                    <div>
                                        <p class="font-semibold text-sm">${service.service} <span class="font-normal text-gray-500">- ${service.description}</span></p>
                                        <p class="text-xs text-gray-400">Estimasi ${service.etd}</p>
                                    </div>
                                </div>
                                <span class="font-bold text-pink-500 text-sm whitespace-nowrap ml-4">Rp ${Number(service.cost).toLocaleString('id-ID')}</span>
                            </label>`;
                    });
                    $('#ongkirList').html(html);
                    $('#ongkirOptions').removeClass('hidden');
                } else {
                    $('#ongkirList').html('<p class="text-sm text-gray-400">Tidak ada layanan tersedia untuk rute ini.</p>');
                    $('#ongkirOptions').removeClass('hidden');
                }
            },
            error: function(xhr) {
                $('#ongkirLoading').addClass('hidden');
                let msg = 'Gagal mengambil data ongkir. Coba lagi.';
                if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                else if (xhr.status === 419) msg = 'Sesi habis, silakan refresh halaman.';
                alert(msg);
            }
        });
    });

    function selectOngkir(el) {
        const cost  = parseInt(el.dataset.cost);
        const label = el.dataset.label;
        const kurir = $('#courierSelect option:selected').text();
        const total = subtotal + cost;

        $('#selectedService').val(kurir + ' - ' + label);
        $('#selectedCost').val(cost);
        $('#displayOngkir').text('Rp ' + cost.toLocaleString('id-ID')).removeClass('text-gray-400').addClass('text-gray-700');
        $('#displayTotal').text('Rp ' + total.toLocaleString('id-ID'));
        $('#btnSelesaikan').prop('disabled', false);
        $('#warningOngkir').addClass('hidden');
    }

    function resetOngkir() {
        $('#selectedService').val('');
        $('#selectedCost').val('');
        $('#displayOngkir').text('Belum dipilih').removeClass('text-gray-700').addClass('text-gray-400');
        $('#displayTotal').text('Rp ' + subtotal.toLocaleString('id-ID'));
        $('#btnSelesaikan').prop('disabled', true);
        $('#warningOngkir').removeClass('hidden');
    }

    // ── Modal Pembayaran ──────────────────────────────────────
    function bukaModal() {
        const cost  = parseInt($('#selectedCost').val()) || 0;
        const total = subtotal + cost;

        // Kode pesanan: PSN-YYYYMMDD-random
        const now = new Date();
        const pad = n => String(n).padStart(2,'0');
        const kode = 'PSN-' + now.getFullYear() + pad(now.getMonth()+1) + pad(now.getDate()) + '-' + Math.floor(Math.random()*900+100);
        $('#modalOrderCode').text(kode);

        // Nama produk & toko dari DOM
        const produkNama = $('[data-produk-nama]').map(function(){ return $(this).data('produk-nama'); }).get().join(', ')
                        || '{{ $carts->first()?->product->name ?? "—" }}';
        const tokoNama   = '{{ $carts->first()?->product->user->name ?? "—" }}';
        const kurirLabel = $('#selectedService').val() || '—';
        const ongkirText = cost > 0 ? 'Rp ' + cost.toLocaleString('id-ID') : '—';
        const totalText  = 'Rp ' + total.toLocaleString('id-ID');

        $('#modalProduk').text(produkNama);
        $('#modalToko').text(tokoNama);
        $('#modalKurir').text(kurirLabel);
        $('#modalOngkir').text(ongkirText);
        $('#modalTotal').text(totalText);

        $('#paymentModal').addClass('show');
        document.body.style.overflow = 'hidden';
    }

    function tutupModal() {
        $('#paymentModal').removeClass('show');
        document.body.style.overflow = '';
    }

    // Tutup modal klik di luar
    $('#paymentModal').on('click', function(e) {
        if ($(e.target).is('#paymentModal')) tutupModal();
    });

    // Escape key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') tutupModal();
    });

    function submitPembayaran() {
    const $btn = $('#paymentModal button[onclick="submitPembayaran()"]');

    // cegah klik dobel
    if ($btn.prop('disabled')) return;

    $btn.prop('disabled', true).html('⏳ Memproses...');

    $.ajax({
        url: $('#checkoutForm').attr('action'),
        method: 'POST',
        data: $('#checkoutForm').serialize(),
        timeout: 30000, // 30 detik — kalau lebih, anggap gagal supaya tidak stuck selamanya
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'Accept': 'application/json'
        },
        success: function(response) {
            console.log('Checkout response:', response); // cek di console browser

            if (response.success && response.snap_token) {
                if (typeof snap === 'undefined') {
                    alert('Snap.js belum termuat. Refresh halaman dan coba lagi.');
                    $btn.prop('disabled', false).html('💳 Bayar Sekarang');
                    return;
                }

                snap.pay(response.snap_token, {
                    onSuccess: function() {
                        window.location.href = '/orders/purchases';
                    },
                    onPending: function() {
                        window.location.href = '/orders/purchases';
                    },
                    onError: function(result) {
                        console.error('Snap error:', result);
                        alert('Pembayaran gagal. Silakan coba lagi.');
                        $btn.prop('disabled', false).html('💳 Bayar Sekarang');
                    },
                    onClose: function() {
                        $btn.prop('disabled', false).html('💳 Bayar Sekarang');
                    }
                });

                // Reset tombol setelah snap.pay dipanggil, supaya tidak stuck
                // kalau popup Midtrans gagal terbuka karena diblokir browser
                $btn.prop('disabled', false).html('💳 Bayar Sekarang');

            } else {
                alert(response.message || 'Gagal membuat pesanan.');
                $btn.prop('disabled', false).html('💳 Bayar Sekarang');
            }
        },
        error: function(xhr, status) {
            console.error('Checkout AJAX error:', status, xhr.responseText);

            let msg = 'Gagal membuat pesanan. Coba lagi.';
            if (status === 'timeout') {
                msg = 'Server terlalu lama merespons. Coba lagi.';
            } else if (xhr.status === 422 && xhr.responseJSON?.errors) {
                msg = Object.values(xhr.responseJSON.errors).flat().join('\n');
            } else if (xhr.responseJSON?.message) {
                msg = xhr.responseJSON.message;
            }
            alert(msg);
            $btn.prop('disabled', false).html('💳 Bayar Sekarang');
        }
    });
}
</script>

@endsection