@php
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\Storage;
    use App\Models\Cart;
    use App\Models\Wallet;

    $navCategories = [
        ['label' => 'Semua',     'value' => null],
        ['label' => 'Wanita',    'value' => 'fashion-wanita'],
        ['label' => 'Pria',      'value' => 'fashion-pria'],
        ['label' => 'Branded',   'value' => 'branded'],
        ['label' => 'Aksesoris', 'value' => 'aksesoris'],
        ['label' => '🔥 Sale',   'value' => 'sale', 'highlight' => true],
    ];

    $currentCategory = request('category');
    $cartCount = Auth::check() ? Cart::where('user_id', Auth::id())->sum('quantity') : 0;
    $walletBalance = Auth::check() ? Wallet::where('user_id', Auth::id())->value('balance') ?? 0 : 0;
@endphp
 
<header class="bg-white sticky top-0 z-50"
        style="border-bottom: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
 
    {{-- ═══════════════════════════════════════
         TOP BAR: Logo | Search | Auth
    ═══════════════════════════════════════ --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center gap-4 h-16">
 
            {{-- ── LOGO ── --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2 flex-shrink-0">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="#f43f72"
                     style="transition:transform .2s;"
                     onmouseover="this.style.transform='scale(1.12)'"
                     onmouseout="this.style.transform='scale(1)'">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                             2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09
                             C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5
                             c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                <span style="font-size:1.1rem;font-weight:800;letter-spacing:-.03em;color:#2B2B2B;">
    RE-LOVE
</span>
            </a>
 
            {{-- ── SEARCH → /explore ── --}}
            <form action="{{ route('explore') }}" method="GET"
                  class="flex-1 max-w-lg mx-auto">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                         style="color:#9ca3af;" width="15" height="15"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari baju, tas, sepatu preloved..."
                           style="width:100%;padding:.55rem 1rem .55rem 2.4rem;
                                  font-size:.85rem;font-family:inherit;
                                  background:#f9fafb;border:1.5px solid #e5e7eb;
                                  border-radius:9999px;outline:none;transition:all .2s;"
                           onfocus="this.style.borderColor='#f43f72';
                                    this.style.background='white';
                                    this.style.boxShadow='0 0 0 3px rgba(244,63,114,.1)';"
                           onblur="this.style.borderColor='#e5e7eb';
                                   this.style.background='#f9fafb';
                                   this.style.boxShadow='none';">
                </div>
            </form>
 
            {{-- ── RIGHT SIDE ── --}}
            <div class="flex items-center gap-2 flex-shrink-0">
 
                @auth
 
                    {{-- Cart icon --}}
                    <a href="{{ route('cart.index') }}"
                       class="relative p-2 rounded-full hover:bg-gray-100 transition-colors"
                       style="color:#374151;" title="Keranjang">
                        <svg width="21" height="21" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5
                                     M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17
                                     m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        @if($cartCount > 0)
                            <span style="position:absolute;top:2px;right:2px;
                                         background:#f43f72;color:white;
                                         font-size:.65rem;font-weight:700;
                                         min-width:16px;height:16px;
                                         border-radius:9999px;
                                         display:flex;align-items:center;
                                         justify-content:center;padding:0 3px;">
                                {{ $cartCount > 9 ? '9+' : $cartCount }}
                            </span>
                        @endif
                    </a>
                    {{-- Pesan Nego --}}
<a href="{{ route('messages.index') }}"
   class="relative p-2 rounded-full hover:bg-gray-100 transition-colors"
   style="color:#374151;"
   title="Pesan Nego">

    <svg width="21" height="21"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         viewBox="0 0 24 24">
        <path stroke-linecap="round"
              stroke-linejoin="round"
              d="M8 10h8M8 14h5m-7 6l2.5-2H19a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h.5L6 20z"/>
    </svg>

    @php
        $negoCount = \App\Models\Negotiation::where('seller_id', Auth::id())
                    ->where('status','pending')
                    ->count();
    @endphp

    @if($negoCount > 0)
        <span style="
            position:absolute;
            top:2px;
            right:2px;
            background:#f43f72;
            color:white;
            font-size:.65rem;
            font-weight:700;
            min-width:16px;
            height:16px;
            border-radius:9999px;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:0 3px;">
            {{ $negoCount > 9 ? '9+' : $negoCount }}
        </span>
    @endif

</a>
 
                    {{-- ── USER DROPDOWN ── --}}
                    <div class="relative" data-dropdown>
 
                        <button onclick="toggleDropdown(this)"
                                class="flex items-center gap-2 px-1 py-1 rounded-full
                                       hover:bg-gray-100 transition-colors">
 
                            {{-- Avatar: foto jika ada, inisial jika tidak --}}
                            @if(Auth::user()->avatar)
                                <img src="{{ Storage::url(Auth::user()->avatar) }}"
                                     alt="{{ Auth::user()->name }}"
                                     style="width:32px;height:32px;border-radius:9999px;
                                            object-fit:cover;border:2px solid #fce7f3;">
                            @else
                                <div style="width:32px;height:32px;
                                            background:linear-gradient(135deg,#fce7f3,#fde8ef);
                                            border-radius:9999px;
                                            display:flex;align-items:center;justify-content:center;
                                            color:#f43f72;font-weight:700;font-size:.8rem;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
 
                            <svg width="12" height="12" fill="none" stroke="currentColor"
                                 stroke-width="2.5" viewBox="0 0 24 24" style="color:#9ca3af;">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
 
                        {{-- Dropdown panel --}}
                        <div data-dropdown-menu
                             class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl py-1.5 z-50"
                             style="box-shadow:0 8px 30px rgba(0,0,0,.12);
                                    border:1px solid #f3f4f6;">
 
                            {{-- User info --}}
                            <div style="padding:12px 16px 10px;border-bottom:1px solid #f3f4f6;">
                                <p style="font-size:.875rem;font-weight:700;color:#111827;
                                          white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ Auth::user()->name }}
                                </p>
                                <p style="font-size:.75rem;color:#9ca3af;margin-top:1px;
                                          white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>
 
                            {{-- Menu items --}}
                            <div style="padding:6px 0;">

    {{-- Lihat Profil --}}
    <a href= "{{ route('store.show', Auth::user()) }}"
       class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">

        <svg width="16" height="16" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24" style="color:#6b7280;">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0z
                     M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>

        <span style="font-size:.875rem;color:#374151;">
            Lihat Profil
        </span>
    </a>

    <div style="border-top:1px solid #f3f4f6;margin:4px 0;"></div>

    {{-- Pesanan --}}
    <a href="{{ route('orders.index') }}"
       class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">

        <svg width="16" height="16" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24" style="color:#6b7280;">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10
                     a2 2 0 002-2V7a2 2 0 00-2-2h-2
                     M9 5a2 2 0 002 2h2a2 2 0 002-2
                     M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>

        <span style="font-size:.875rem;color:#374151;">
            Pesanan
        </span>
    </a>

    {{-- Wallet --}}
<a href="{{ route('wallet.index') }}"
   class="flex items-center justify-between px-4 py-3 hover:bg-gray-50 transition-colors">

    <div class="flex items-center gap-3">
        <svg width="16" height="16" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24" style="color:#6b7280;">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M17 9V7a4 4 0 00-8 0v2M5 9h14v10H5z"/>
        </svg>
        <span style="font-size:.875rem;color:#374151;">
            Wallet
        </span>
    </div>

    <span style="font-size:.8rem;color:#9ca3af;">
        Rp {{ number_format($walletBalance, 0, ',', '.') }}
    </span>
</a>
        
    <div style="border-top:1px solid #f3f4f6;margin:4px 0;"></div>

    {{-- Mulai Berjualan --}}
    <a href="{{ route('my-products') }}"
   class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">

    <svg width="16" height="16"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         viewBox="0 0 24 24"
         style="color:#6b7280;">
        <path stroke-linecap="round"
              stroke-linejoin="round"
              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4
                 m0-10L4 7m8 4v10M4 7v10l8 4"/>
    </svg>

    <span style="font-size:.875rem;color:#374151;">
        Kelola Produk
    </span>

</a>

    <div style="border-top:1px solid #f3f4f6;margin:4px 0;"></div>

    {{-- Settings --}}
    <a href="{{ route('profile') }}"
       class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">

        <svg width="16" height="16" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24" style="color:#6b7280;">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 8a4 4 0 100 8 4 4 0 000-8zm0-6v2m0 16v2
                     m8-10h2M2 12h2m13.657-6.343l1.414 1.414
                     M4.929 19.071l1.414-1.414m0-11.314L4.929 4.929
                     m14.142 14.142l-1.414-1.414"/>
        </svg>

        <span style="font-size:.875rem;color:#374151;">
            Settings
        </span>
    </a>
    <a href="{{ route('my.negotiations') }}"
   class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">

   <svg width="16" height="16" viewBox="0 0 24 24" fill="#6b7280"
         style="transition:transform .2s;"
         onmouseover="this.style.transform='scale(1.12)'"
         onmouseout="this.style.transform='scale(1)'">
        <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5
                 c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5
                 s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5
                 l-2 2v1h16v-1l-2-2z"/>
    </svg>

    <span style="font-size:.875rem;color:#374151;">
        Nego Saya
    </span>

</a>

</div>
 
                            {{-- Logout --}}
                            <div style="border-top:1px solid #f3f4f6;padding:4px 0 2px;">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="flex items-center gap-3 w-full px-4 py-2.5
                                                   text-sm hover:bg-red-50 transition-colors"
                                            style="color:#ef4444;">
                                        <svg width="15" height="15" fill="none" stroke="currentColor"
                                             stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M17 16l4-4m0 0l-4-4m4 4H7
                                                     m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3
                                                     V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                        </svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
 
                    {{-- Tombol + Jual — hanya untuk seller --}}

                        <a href="{{ auth()->user()->is_seller ? route('sell.check') : route('seller.setup') }}"
                           style="background:#f43f72;color:white;
                                  font-size:.85rem;font-weight:700;
                                  padding:.45rem 1.1rem;border-radius:9999px;
                                  transition:all .2s;white-space:nowrap;
                                  text-decoration:none;"
                           onmouseover="this.style.background='#e0305f';
                                        this.style.boxShadow='0 4px 12px rgba(244,63,114,.3)';
                                        this.style.transform='translateY(-1px)';"
                           onmouseout="this.style.background='#f43f72';
                                       this.style.boxShadow='none';
                                       this.style.transform='translateY(0)';">
                            + Jual
                        </a>
 
                @endauth
            </div>
        </div>
    </div>
 
    {{-- ═══════════════════════════════════════
         CATEGORY NAV
    ═══════════════════════════════════════ --}}
    <nav style="border-top:1px solid #f3f4f6;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex items-center hide-scrollbar" style="overflow-x:auto;">
                @foreach($navCategories as $cat)
                    @php
                        $isActive    = $currentCategory === $cat['value']
                                       || ($cat['value'] === null && !$currentCategory);
                        $isHighlight = !empty($cat['highlight']);
                        $color       = $isActive ? '#f43f72' : ($isHighlight ? '#f43f72' : '#6b7280');
                        $border      = $isActive ? '#f43f72' : 'transparent';
                        $weight      = ($isActive || $isHighlight) ? '700' : '500';
                    @endphp
                    <a href="{{ $cat['value']
                                 ? route('explore', ['category' => $cat['value']])
                                 : route('explore') }}"
                       style="white-space:nowrap;font-size:.85rem;
                              font-weight:{{ $weight }};
                              padding:.75rem 0;margin-right:1.5rem;
                              border-bottom:2px solid {{ $border }};
                              color:{{ $color }};
                              transition:color .15s,border-color .15s;
                              text-decoration:none;display:block;"
                       @if(!$isActive)
                           onmouseover="this.style.color='#111827';
                                        this.style.borderColor='#d1d5db';"
                           onmouseout="this.style.color='{{ $color }}';
                                       this.style.borderColor='transparent';"
                       @endif>
                        {{ $cat['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </nav>
 
</header>
 
<script>
    function toggleDropdown(btn) {
        const menu = btn.closest('[data-dropdown]').querySelector('[data-dropdown-menu]');
        const isHidden = menu.classList.contains('hidden');
        document.querySelectorAll('[data-dropdown-menu]').forEach(m => m.classList.add('hidden'));
        if (isHidden) menu.classList.remove('hidden');
    }
    document.addEventListener('click', function (e) {
        document.querySelectorAll('[data-dropdown]').forEach(function (el) {
            if (!el.contains(e.target)) {
                el.querySelector('[data-dropdown-menu]')?.classList.add('hidden');
            }
        });
    });
</script>