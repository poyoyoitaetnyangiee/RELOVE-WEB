@php
use Illuminate\Support\Facades\Storage;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
@endphp
 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') RE-LOVE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after {
            font-family: 'Inter', sans-serif;
        }
        .font-playfair { font-family: 'Playfair Display', serif; }
 
        /* ============================================================
           COLOR PALETTE
           Silver Bird   #F9F4F0  — main bg / light surface
           Mindaro       #D6EF70  — accent / CTA (lime green)
           Cautious Grey #E0D7D9  — card bg / subtle bg
           Grape Creme   #BEBBB9  — border / muted element
           Wicker Basket #847567  — secondary text / earthy warmth
           Umbra         #231E1C  — primary text / dark elements
        ============================================================ */
        :root {
            --silver-bird:   #aa815f;
            --mindaro:       #D6EF70;
            --mindaro-dark:  #b8d450;
            --cautious-grey: #E0D7D9;
            --grape-creme:   #BEBBB9;
            --wicker:        #847567;
            --umbra:         #231E1C;
            /* Legacy aliases kept for backward compat */
            --pink:          #D6EF70;
            --pink-light:    rgba(214,239,112,0.15);
            --pink-hover:    #b8d450;
            --dark:          #231E1C;
            --gray-text:     #847567;
            --border:        #E0D7D9;
        }
 
        /* === GLOBAL RESET === */
        html { scroll-behavior: smooth; }
 
        /* === SCROLLBAR === */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
 
        /* === BUTTONS === */
        .btn-primary {
            background-color: var(--mindaro);
            color: var(--umbra);
            border-radius: 9999px;
            padding: 0.5rem 1.25rem;
            font-weight: 700;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(214,239,112,0.35);
        }
        .btn-primary:hover {
            background-color: var(--mindaro-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(214,239,112,0.45);
        }
 
        .btn-secondary {
            background-color: var(--umbra);
            color: var(--silver-bird);
            border-radius: 9999px;
            padding: 0.5rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }
        .btn-secondary:hover {
            background-color: var(--wicker);
            transform: translateY(-1px);
        }
 
        /* === CARDS === */
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.08);
        }
 
        /* === BADGE === */
        .badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }
 
        /* === ALERTS === */
        .alert {
            border-radius: 12px;
            padding: 0.85rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }
        .alert-error {
            background: #fff1f5;
            border: 1px solid #fecdd3;
            color: #be185d;
        }
 
        /* === FORM INPUTS === */
        .input {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.875rem;
            color: var(--dark);
            background: white;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .input:focus {
            outline: none;
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(244, 63, 114, 0.08);
        }
 
        /* === PRODUCT PRICE === */
        .price {
            font-size: 1rem;
            font-weight: 700;
            color: var(--dark);
        }
 
        /* === CATEGORY TAG === */
        .category-tag {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.2rem 0.6rem;
            background: rgba(214,239,112,0.18);
            color: #5a6e00;
            border-radius: 9999px;
            display: inline-block;
            border: 1px solid rgba(214,239,112,0.40);
        }
 
        /* === SECTION TITLE === */
        .section-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -0.02em;
        }

        /* === PRODUCT CARD (dipakai di dashboard, explore, dan produk terkait) === */
.plv-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}
@media (max-width: 768px) {
    .plv-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
}

.plv-card {
    display: block;
    text-decoration: none;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #efefef;
    background: #fff;
    transition: transform .25s ease, box-shadow .25s ease;
    color: inherit;
}
.plv-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,.1);
}
.plv-card-img-wrap {
    position: relative;
    overflow: hidden;
    background: #f5f5f5;
}
.plv-card-img-wrap img {
    width: 100%;
    aspect-ratio: 1/1;
    object-fit: cover;
    display: block;
    transition: transform .3s ease;
}
.plv-card:hover .plv-card-img-wrap img { transform: scale(1.04); }

.card-disc-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    background: #e91e8c;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 20px;
}
.plv-card-body { padding: 10px 12px 14px; }
.card-brand  { font-size: 11px; font-weight: 600; color: #7c3aed; display: block; margin-bottom: 3px; }
.card-name   { font-size: 13px; font-weight: 600; color: #111; line-height: 1.4; margin-bottom: 4px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.card-price  { font-size: 14px; font-weight: 800; color: #e91e8c; }
.card-orig   { font-size: 11px; color: #bbb; text-decoration: line-through; margin-top: 2px; }
 
        /* === SKELETON LOADING === */
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e8e8e8 50%, #f0f0f0 75%);
            background-size: 1000px 100%;
            animation: shimmer 1.5s infinite linear;
            border-radius: 8px;
        }
    </style>
    @stack('styles')
</head>
<body style="background:#F9F4F0;" class="text-gray-900 antialiased">
 
    @include('v_layouts.header')
 
    <main>
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5">
            <div class="alert alert-success">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5">
            <div class="alert alert-error">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </div>
</main>
 
        <!-- ==================== FOOTER ==================== -->
    <footer style="background:#231E1C;color:#F9F4F0;" class="mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-10">
 
                <!-- Brand Col -->
                <div class="col-span-2 md:col-span-1">
                    <a href="/" class="flex items-center gap-2 mb-4">
                        <svg width="22" height="20" viewBox="0 0 24 22" fill="none">
                            <path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791 3.068-5.191 5.281-5.191 1.312 0 4.151.501 5.719 4.457 1.59-3.968 4.464-4.447 5.726-4.447 2.54 0 5.274 1.621 5.274 5.181 0 4.069-5.136 8.625-11 14.402z"
                                  fill="#D6EF70"/>
                        </svg>
                        <span class="text-lg font-bold tracking-tight" style="color:#F9F4F0;">RE-LOVE</span>
                    </a>
                    <p class="text-sm leading-relaxed" style="color:#847567;">
                        Platform jual beli fashion preloved &amp; thrift terpercaya. Belanja cerdas, tampil keren.
                    </p>
                    <!-- Socmed -->
                    <div class="flex items-center gap-3 mt-5">
                        <a href="#" class="w-8 h-8 rounded-full flex items-center justify-center transition"
                           style="background:rgba(249,244,240,0.08);color:#BEBBB9;"
                           onmouseover="this.style.background='#D6EF70';this.style.color='#231E1C';"
                           onmouseout="this.style.background='rgba(249,244,240,0.08)';this.style.color='#BEBBB9';">
                            <i class="fab fa-instagram text-xs"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full flex items-center justify-center transition"
                           style="background:rgba(249,244,240,0.08);color:#BEBBB9;"
                           onmouseover="this.style.background='#D6EF70';this.style.color='#231E1C';"
                           onmouseout="this.style.background='rgba(249,244,240,0.08)';this.style.color='#BEBBB9';">
                            <i class="fab fa-tiktok text-xs"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full flex items-center justify-center transition"
                           style="background:rgba(249,244,240,0.08);color:#BEBBB9;"
                           onmouseover="this.style.background='#D6EF70';this.style.color='#231E1C';"
                           onmouseout="this.style.background='rgba(249,244,240,0.08)';this.style.color='#BEBBB9';">
                            <i class="fab fa-whatsapp text-xs"></i>
                        </a>
                    </div>
                </div>
 
                <!-- Belanja -->
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-widest mb-5" style="color:#847567;">Belanja</h4>
                    <ul class="space-y-3 text-sm" style="color:#BEBBB9;">
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Wanita</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Pria</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Branded</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Anak</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors font-medium" style="color:#D6EF70;">🔥 Sale</a></li>
                    </ul>
                </div>
 
                <!-- Jual -->
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-widest mb-5" style="color:#847567;">Jual</h4>
                    <ul class="space-y-3 text-sm" style="color:#BEBBB9;">
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Cara Menjual</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Panduan Harga</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Daftar Seller</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Tips Foto Produk</a></li>
                    </ul>
                </div>
 
                <!-- Bantuan -->
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-widest mb-5" style="color:#847567;">Bantuan</h4>
                    <ul class="space-y-3 text-sm" style="color:#BEBBB9;">
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Hubungi Kami</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-[#D6EF70] transition-colors">Syarat &amp; Ketentuan</a></li>
                    </ul>
                </div>
            </div>
 
            <div class="mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs"
                 style="border-top:1px solid rgba(249,244,240,0.08);color:#847567;">
                <p>&copy; 2026 RE-LOVE Web. All rights reserved.</p>
                <p>Made with <span style="color:#D6EF70;">passion</span> in Indonesia</p>
            </div>
        </div>
    </footer>
 
    @stack('scripts')
 
    <script>
        // Close any open dropdown when clicking outside
        document.addEventListener('click', function (e) {
            document.querySelectorAll('[data-dropdown]').forEach(function (el) {
                if (!el.contains(e.target)) {
                    const menu = el.querySelector('[data-dropdown-menu]');
                    if (menu) menu.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>