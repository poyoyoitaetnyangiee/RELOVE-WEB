@extends('v_layouts.app')

@section('title', 'Jual Produk —')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold text-black mb-10">Jual Produk Baru</h1>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
        @csrf

        <div class="space-y-10">

            <!-- Foto -->
            <div>
                <h2 class="font-bold text-black mb-3">Foto</h2>

                <div class="grid grid-cols-4 gap-3" id="photoGrid"></div>

                <input type="file" name="images[]" multiple accept="image/*" id="productImages" class="hidden">
                <p class="text-sm text-gray-500 mt-3">Maksimal 8 foto. Foto pertama jadi foto sampul. Ukuran tiap foto maks. 2 MB.</p>
                <p id="photoError" class="text-sm text-red-500 mt-2 hidden"></p>
            </div>

            <!-- Judul -->
            <div>
                <h2 class="font-bold text-black mb-3">Judul</h2>
                <input type="text" name="name" required placeholder="cth. Kemeja flanel pria"
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl text-base placeholder-gray-400 focus:outline-none focus:border-black transition">
            </div>

            <!-- Deskripsi -->
            <div>
                <h2 class="font-bold text-black mb-3">Deskripsi</h2>
                <div class="relative">
                    <textarea name="description" id="description" rows="4" required maxlength="500"
                              placeholder="Tuliskan detail barangmu, termasuk kondisi, ukuran, bahan, dan minus atau bekas pakai."
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl text-base placeholder-gray-400 focus:outline-none focus:border-black transition resize-none"></textarea>
                    <span id="descCount" class="absolute bottom-3 right-4 text-sm text-gray-400">0/500</span>
                </div>
            </div>

            <!-- Detail -->
            <div>
                <h2 class="font-bold text-black text-lg mb-5">Detail</h2>

                <div class="space-y-6">
                    <!-- Merk / Brand -->
                    <div>
                        <label class="block text-gray-600 text-sm mb-2">Merk / Brand</label>
                        <div class="relative">
                            <select name="brand" required
                                    class="w-full appearance-none px-4 py-3 border border-gray-300 rounded-xl text-base text-black focus:outline-none focus:border-black transition bg-white">
                                <option value="">Pilih merk</option>
                                <optgroup label="Merk Fashion Wanita">
                                    <option value="Zara">Zara</option>
                                    <option value="H&M">H&M</option>
                                    <option value="Mango">Mango</option>
                                    <option value="Uniqlo">Uniqlo</option>
                                    <option value="Forever 21">Forever 21</option>
                                    <option value="Colorbox">Colorbox</option>
                                    <option value="Bershka">Bershka</option>
                                    <option value="Pull & Bear">Pull & Bear</option>
                                </optgroup>
                                <optgroup label="Merk Fashion Pria">
                                    <option value="Uniqlo">Uniqlo</option>
                                    <option value="H&M">H&M</option>
                                    <option value="Supreme">Supreme</option>
                                    <option value="The North Face">The North Face</option>
                                    <option value="Giordano">Giordano</option>
                                    <option value="Baleno">Baleno</option>
                                </optgroup>
                                <optgroup label="Merk Lokal Populer">
                                    <option value="Erigo">Erigo</option>
                                    <option value="Bloods">Bloods</option>
                                    <option value="Scream">Scream</option>
                                    <option value="3Second">3Second</option>
                                    <option value="Vans">Vans</option>
                                    <option value="Converse">Converse</option>
                                    <option value="Adidas">Adidas</option>
                                    <option value="Nike">Nike</option>
                                    <option value="Puma">Puma</option>
                                </optgroup>
                                <optgroup label="Aksesoris">
                                    <option value="Pandora">Pandora</option>
                                    <option value="Chrome Hearts">Chrome Hearts</option>
                                    <option value="Catalyst">Catalyst</option>
                                    <option value="Polo">Polo</option>
                                </optgroup>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Jenis Produk -->
                    <div>
                        <label class="block text-gray-600 text-sm mb-2">Jenis Produk</label>
                        <div class="relative">
                            <select name="product_type" required
                                    class="w-full appearance-none px-4 py-3 border border-gray-300 rounded-xl text-base text-black focus:outline-none focus:border-black transition bg-white">
                                <option value="">Pilih jenis produk</option>
                                <optgroup label="Atasan (Pria)">
                                    <option value="kemeja_pria">Kemeja Pria</option>
                                    <option value="kaos_pria">Kaos Pria</option>
                                    <option value="polo_pria">Polo Shirt Pria</option>
                                    <option value="kaus_pria">Kaus / Hoodie Pria</option>
                                    <option value="jaket_pria">Jaket Pria</option>
                                </optgroup>
                                <optgroup label="Atasan (Wanita)">
                                    <option value="kemeja_wanita">Kemeja Wanita</option>
                                    <option value="kaos_wanita">Kaos Wanita</option>
                                    <option value="blouse">Blouse</option>
                                    <option value="dress">Dress / Gaun</option>
                                    <option value="kebaya">Kebaya</option>
                                    <option value="kaus_wanita">Kaus / Hoodie Wanita</option>
                                    <option value="jaket_wanita">Jaket Wanita</option>
                                </optgroup>
                                <optgroup label="Bawahan">
                                    <option value="celana_panjang">Celana Panjang</option>
                                    <option value="celana_pendek">Celana Pendek</option>
                                    <option value="jeans">Jeans</option>
                                    <option value="rok">Rok</option>
                                    <option value="legging">Legging</option>
                                </optgroup>
                                <optgroup label="Alas Kaki">
                                    <option value="sepatu_olahraga">Sepatu Olahraga</option>
                                    <option value="sepatu_casual">Sepatu Casual</option>
                                    <option value="sepatu_formal">Sepatu Formal</option>
                                    <option value="sneakers">Sneakers</option>
                                    <option value="sandal">Sandal</option>
                                    <option value="heels">Heels</option>
                                    <option value="flat_shoes">Flat Shoes</option>
                                </optgroup>
                                <optgroup label="Aksesoris & Lainnya">
                                    <option value="tas">Tas</option>
                                    <option value="dompet">Dompet</option>
                                    <option value="topi">Topi</option>
                                    <option value="ikat_pinggang">Ikat Pinggang</option>
                                    <option value="jam_tangan">Jam Tangan</option>
                                    <option value="kacamata">Kacamata</option>
                                    <option value="perhiasan">Perhiasan</option>
                                </optgroup>
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-gray-600 text-sm mb-2">Category</label>
                        <div class="relative">
                            <select name="category_id" required
                                    class="w-full appearance-none px-4 py-3 border border-gray-300 rounded-xl text-base text-black focus:outline-none focus:border-black transition bg-white">
                                <option value="">Pilih category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none"></i>
                        </div>
                    </div>

                    <!-- Kondisi -->
                    <div>
                        <label class="block text-gray-600 text-sm mb-2">Kondisi Barang</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <label class="flex items-start gap-2 p-3 border border-gray-300 rounded-xl cursor-pointer hover:border-black transition">
                                <input type="radio" name="condition" value="like_new" required class="mt-1">
                                <div>
                                    <span class="font-medium text-black text-sm">Seperti Baru</span>
                                    <p class="text-xs text-gray-500">Dipakai 1-2x, 99% mulus</p>
                                </div>
                            </label>
                            <label class="flex items-start gap-2 p-3 border border-gray-300 rounded-xl cursor-pointer hover:border-black transition">
                                <input type="radio" name="condition" value="good" required class="mt-1">
                                <div>
                                    <span class="font-medium text-black text-sm">Bagus</span>
                                    <p class="text-xs text-gray-500">Masih layak pakai, ada sedikit bekas</p>
                                </div>
                            </label>
                            <label class="flex items-start gap-2 p-3 border border-gray-300 rounded-xl cursor-pointer hover:border-black transition">
                                <input type="radio" name="condition" value="fair" required class="mt-1">
                                <div>
                                    <span class="font-medium text-black text-sm">Cukup Baik</span>
                                    <p class="text-xs text-gray-500">Masih berfungsi, ada kekurangan</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Berat Barang -->
                    <div>
                        <label class="block text-gray-600 text-sm mb-2">Berat Barang</label>
                        <div class="relative">
                            <input type="number" name="weight" required min="1" placeholder="250"
                                   class="w-full px-4 py-3 pr-14 border border-gray-300 rounded-xl text-base placeholder-gray-400 focus:outline-none focus:border-black transition">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm">gram</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">Dipakai untuk menghitung ongkos kirim</p>
                    </div>
                </div>
            </div>

            <!-- Harga -->
            <div>
                <h2 class="font-bold text-black text-lg mb-5">Harga</h2>

                <div class="space-y-6">
                    <div>
                        <input type="number" name="price" required min="1000" placeholder="Rp 0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl text-base placeholder-gray-400 focus:outline-none focus:border-black transition">
                        <p class="text-sm text-gray-500 mt-1">Minimum Rp 1.000</p>
                    </div>

                    <div>
                        <label class="block text-gray-600 text-sm mb-2">Harga Original (opsional)</label>
                        <input type="number" name="original_price" min="0" placeholder="Rp 0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl text-base placeholder-gray-400 focus:outline-none focus:border-black transition">
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('dashboard') }}"
                   class="px-6 py-3 border border-gray-300 text-gray-600 font-medium rounded-full hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-8 py-3 bg-black text-white font-semibold rounded-full hover:bg-gray-800 transition">
                    Tambah Produk
                </button>
            </div>

        </div>
    </form>
</div>

@push('scripts')
<script>
    // Counter karakter deskripsi
    const descEl = document.getElementById('description');
    const descCount = document.getElementById('descCount');
    descEl.addEventListener('input', function () {
        descCount.textContent = `${this.value.length}/500`;
    });

    // Grid upload foto
    const MAX_PHOTOS = 8;
    const MAX_SIZE = 2 * 1024 * 1024; // 2MB
    let photoFiles = [];

    const fileInput = document.getElementById('productImages');
    const grid = document.getElementById('photoGrid');
    const errorEl = document.getElementById('photoError');

    function showError(msg) {
        errorEl.textContent = msg;
        errorEl.classList.remove('hidden');
    }

    function clearError() {
        errorEl.classList.add('hidden');
    }

    function updateFileInput() {
        const dt = new DataTransfer();
        photoFiles.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
    }

    function renderGrid() {
        grid.innerHTML = '';

        for (let i = 0; i < MAX_PHOTOS; i++) {
            const slot = document.createElement('div');
            const file = photoFiles[i];

            if (file) {
                slot.className = 'relative aspect-square rounded-xl overflow-hidden border border-gray-200';
                const url = URL.createObjectURL(file);
                slot.innerHTML = `
                    <img src="${url}" class="w-full h-full object-cover">
                    ${i === 0 ? '<span class="absolute top-1 left-1 bg-black text-white text-[10px] font-semibold px-2 py-0.5 rounded-full">Sampul</span>' : ''}
                    <button type="button" data-index="${i}" class="removeBtn absolute top-1 right-1 bg-black/60 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-black/80">
                        <i class="fas fa-times"></i>
                    </button>
                `;
            } else {
                slot.className = 'aspect-square rounded-xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center cursor-pointer hover:border-black hover:bg-gray-50 transition';
                slot.innerHTML = `
                    <i class="fas fa-plus text-gray-400 text-lg mb-1"></i>
                    <span class="text-[11px] text-gray-400">${i === 0 ? 'Utama' : 'Tambah'}</span>
                `;
                slot.addEventListener('click', () => fileInput.click());
            }

            grid.appendChild(slot);
        }

        grid.querySelectorAll('.removeBtn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                photoFiles.splice(parseInt(btn.dataset.index), 1);
                updateFileInput();
                renderGrid();
            });
        });
    }

    fileInput.addEventListener('change', function (e) {
        clearError();
        const newFiles = Array.from(e.target.files);
        const remainingSlots = MAX_PHOTOS - photoFiles.length;

        if (newFiles.length > remainingSlots) {
            showError(`Maksimal ${MAX_PHOTOS} foto. Hanya ${remainingSlots} foto yang ditambahkan.`);
        }

        for (const file of newFiles.slice(0, remainingSlots)) {
            if (file.size > MAX_SIZE) {
                showError(`File "${file.name}" lebih dari 2MB dan dilewati.`);
                continue;
            }
            photoFiles.push(file);
        }

        updateFileInput();
        renderGrid();
        // PERBAIKAN: fileInput.value = '' dihapus agar file tidak hilang sebelum form dikirim
    });

    // Pastikan semua file ter-attach saat form di-submit
    document.getElementById('productForm').addEventListener('submit', function () {
        updateFileInput();
    });

    renderGrid();
</script>
@endpush
@endsection