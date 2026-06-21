@extends('v_layouts.auth')

@section('title', 'Masuk —')

@section('content')
<div class="min-h-screen flex">

    {{-- ============================================================ --}}
    {{-- KIRI : Brand Panel (Umbra dark)                              --}}
    {{-- ============================================================ --}}
    <div class="hidden lg:flex lg:w-[45%] auth-panel-bg relative overflow-hidden flex-col justify-between p-14 animate-panel">

        {{-- Orbs --}}
        <div class="orb w-72 h-72 bg-[#D6EF70] opacity-10  -top-24   -left-16" style="animation-delay:0s;"></div>
        <div class="orb w-56 h-56 bg-[#847567] opacity-20   bottom-0   right-0"  style="animation-delay:2s;"></div>
        <div class="orb w-44 h-44 bg-[#D6EF70] opacity-08  top-1/2  right-10"  style="animation-delay:1.2s;"></div>

        {{-- Decorative rings --}}
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[480px] h-[480px] rounded-full pointer-events-none" style="border:1px solid rgba(249,244,240,0.04);"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] rounded-full pointer-events-none" style="border:1px solid rgba(249,244,240,0.06);"></div>

        {{-- ---- LOGO ---- --}}
        <div class="relative z-20 flex items-center gap-2.5">
            <svg width="24" height="22" viewBox="0 0 24 22" fill="none">
                <path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791 3.068-5.191
                         5.281-5.191 1.312 0 4.151.501 5.719 4.457 1.59-3.968
                         4.464-4.447 5.726-4.447 2.54 0 5.274 1.621 5.274 5.181
                         0 4.069-5.136 8.625-11 14.402z"
                      fill="#621d1d"/>
            </svg>
            <span style="color:#F9F4F0;font-size:18px;font-weight:700;letter-spacing:-0.02em;">RE-LOVE</span>
        </div>

        {{-- ---- HEADLINE ---- --}}
        <div class="relative z-20">
            <p class="text-[11px] font-semibold tracking-[0.14em] uppercase mb-3"
               style="color:#D6EF70;">WEAR MORE, WASTE LESS </p>
            <h2 class="font-playfair font-normal leading-[1.1] mb-5"
                style="color:#F9F4F0;font-size:48px;">
                Temukan fashion<br>
                <em>preloved terbaik</em><br>
                <span style="color:#D6EF70;">untukmu.</span>
            </h2>
            <p style="color:rgba(249,244,240,0.50);font-size:13.5px;line-height:1.7;max-width:280px;">
                Ribuan item branded &amp; thrift berkualitas. Belanja cerdas, tampil keren, hemat budget.
            </p>
        </div>

        {{-- Spacer to push headline to vertical center --}}
        <div></div>

    </div>

    {{-- ============================================================ --}}
    {{-- KANAN : Form Panel (Silver Bird bg)                          --}}
    {{-- ============================================================ --}}
    <div class="flex-1 flex items-center justify-center px-8 py-12" style="background:#F9F4F0;">
        <div class="w-full max-w-[380px]">

            

            {{-- Heading --}}
            <div class="animate-form stagger-1 mb-8">
                <p class="text-[11px] font-semibold tracking-[0.13em] uppercase mb-2"
                   style="color:#847567;">Selamat Datang Kembali!</p>
                <h1 class="font-playfair font-normal leading-[1.15]"
                    style="color:#231E1C;font-size:38px;">
                    Masuk ke<br><em>akunmu</em>
                </h1>
                <p class="mt-2" style="color:#BEBBB9;font-size:13px;">
                    Mari melanjutkan belanja item preloved favoritmu
                </p>
            </div>

            {{-- Flash error --}}
            @if (session('error'))
                <div class="animate-form stagger-2 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2"
                     style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                {{-- Email --}}
                <div class="animate-form stagger-2 mb-4">
                    <label class="block text-[11.5px] font-semibold mb-1.5 tracking-wide"
                           style="color:#847567;">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="email@kamu.com" required autocomplete="email"
                           class="auth-input @error('email') is-invalid @enderror">
                    @error('email')
                        <p class="text-xs mt-1.5 flex items-center gap-1" style="color:#C0392B;">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="animate-form stagger-3 mb-7">
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="text-[11.5px] font-semibold tracking-wide"
                               style="color:#847567;">Password</label>
                        <a href="#" class="text-[12px] font-medium hover:underline"
                           style="color:#231E1C;">Lupa password?</a>
                    </div>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="pw-login"
                               required autocomplete="current-password"
                               class="auth-input @error('password') is-invalid @enderror">
                        <button type="button" class="password-toggle"
                                onclick="togglePw('pw-login','login')" aria-label="Tampilkan password">
                            <svg id="eye-login-show" width="18" height="18" fill="none"
                                 stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg id="eye-login-hide" width="18" height="18" fill="none"
                                 stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="hidden">
                                <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24M1 1l22 22"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs mt-1.5 flex items-center gap-1" style="color:#C0392B;">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Submit --}}
                <div class="animate-form stagger-4">
                    <button type="submit" class="btn-auth-primary">
                        Masuk sekarang →
                    </button>
                </div>
            </form>

            {{-- Divider --}}
            <div class="animate-form stagger-5 or-divider">
                <span>atau masuk dengan</span>
            </div>

            {{-- Google --}}
            <div class="animate-form stagger-5">
                <a href="{{ route('auth.google') }}"  class="btn-auth-secondary flex items-center justify-center gap-2.5">
                    <svg width="18" height="18" viewBox="0 0 24 24">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    Lanjutkan dengan Google
                </a>
            </div>

            {{-- Register link --}}
            <p class="animate-form stagger-5 text-center text-sm mt-6"
               style="color:#BEBBB9;">
                Belum punya akun?
                <a href="{{ route('register') }}"
                   class="font-semibold hover:underline ml-1"
                   style="color:#231E1C;">Yuk, daftar! Gratis, kok :D</a>
            </p>

        </div>
    </div>

</div>

<script>
function togglePw(inputId, key) {
    const input    = document.getElementById(inputId);
    const showIcon = document.getElementById('eye-' + key + '-show');
    const hideIcon = document.getElementById('eye-' + key + '-hide');
    if (input.type === 'password') {
        input.type = 'text';
        showIcon.classList.add('hidden');
        hideIcon.classList.remove('hidden');
    } else {
        input.type = 'password';
        showIcon.classList.remove('hidden');
        hideIcon.classList.add('hidden');
    }
}
</script>
@endsection