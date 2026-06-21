@extends('v_layouts.auth')

@section('title', 'Daftar —')

@section('content')
<div class="min-h-screen flex">

    {{-- ============================================================ --}}
    {{-- KIRI : Brand Panel (Umbra dark)                              --}}
    {{-- ============================================================ --}}
    <div class="hidden lg:flex lg:w-[45%] auth-panel-bg relative overflow-hidden flex-col justify-between p-14 animate-panel">

        {{-- Orbs --}}
        <div class="orb w-80 h-80 bg-[#D6EF70] opacity-08  -top-28  -right-20" style="animation-delay:.4s;"></div>
        <div class="orb w-60 h-60 bg-[#847567] opacity-25   bottom-0  left-0"   style="animation-delay:2.2s;"></div>
        <div class="orb w-44 h-44 bg-[#D6EF70] opacity-06  top-1/2   left-1/3" style="animation-delay:1.4s;"></div>

        {{-- Rings --}}
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[460px] h-[460px] rounded-full pointer-events-none"
             style="border:1px solid rgba(249,244,240,0.04);"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[290px] h-[290px] rounded-full pointer-events-none"
             style="border:1px solid rgba(249,244,240,0.07);"></div>

        {{-- ---- LOGO ---- --}}
        <div class="relative z-20 flex items-center gap-2.5">
            <svg width="24" height="22" viewBox="0 0 24 22" fill="none">
                <path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791 3.068-5.191
                         5.281-5.191 1.312 0 4.151.501 5.719 4.457 1.59-3.968
                         4.464-4.447 5.726-4.447 2.54 0 5.274 1.621 5.274 5.181
                         0 4.069-5.136 8.625-11 14.402z"
                      fill="#D6EF70"/>
            </svg>
            <span style="color:#F9F4F0;font-size:18px;font-weight:700;letter-spacing:-0.02em;">RE-LOVE</span>
        </div>

        {{-- ---- HEADLINE ---- --}}
        <div class="relative z-20">
            <p class="text-[11px] font-semibold tracking-[0.14em] uppercase mb-3"
               style="color:#D6EF70;">✦✦✦</p>
            <h2 class="font-playfair font-normal leading-[1.1] mb-5"
                style="color:#F9F4F0;font-size:46px;">
                Bergabung &amp;<br>
                <em>mulai belanja</em><br>
                <span style="color:#D6EF70;">hari ini.</span>
            </h2>
            <p style="color:rgba(249,244,240,0.50);font-size:13.5px;line-height:1.7;max-width:280px;">
                Ribuan item preloved &amp; branded siap kamu temukan.
            </p>
        </div>

        {{-- Spacer --}}
        <div></div>

    </div>

    {{-- ============================================================ --}}
    {{-- KANAN : Form Panel (Silver Bird bg)                          --}}
    {{-- ============================================================ --}}
    <div class="flex-1 flex items-center justify-center px-8 py-10 overflow-y-auto"
         style="background:#F9F4F0;">
        <div class="w-full max-w-[400px]">

            

            

            {{-- Server-side general errors --}}
            @if ($errors->any() && !$errors->has('password') && !$errors->has('role'))
                <div class="animate-form stagger-2 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2"
                     style="background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    Periksa kembali data yang kamu masukkan.
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('register') }}" id="register-form" novalidate>
                @csrf

                {{-- ======================== STEP 1 ======================== --}}
                <div id="step-1">
                    <div class="mb-6 animate-form">
                        <p class="text-[11px] font-semibold tracking-[0.13em] uppercase mb-1"
                           style="color:#847567;">Langkah 1 dari 2</p>
                        <h1 class="font-playfair font-normal leading-[1.15]"
                            style="color:#231E1C;font-size:34px;">Siapa kamu?</h1>
                        <p class="mt-1" style="color:#BEBBB9;font-size:13px;">Isi info dasar dulu, yuk</p>
                    </div>

                    {{-- Nama --}}
                    <div class="mb-4">
                        <label class="block text-[11.5px] font-semibold mb-1.5"
                               style="color:#847567;">Nama lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               placeholder="Nama kamu" required autocomplete="name"
                               class="auth-input @error('name') is-invalid @enderror">
                        @error('name')
                            <p class="text-xs mt-1.5 flex items-center gap-1" style="color:#C0392B;">
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label class="block text-[11.5px] font-semibold mb-1.5"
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

                    {{-- Phone --}}
                    <div class="mb-7">
                        <label class="block text-[11.5px] font-semibold mb-1.5"
                               style="color:#847567;">
                            Nomor telepon
                            <span class="font-light ml-1" style="color:#BEBBB9;">(opsional)</span>
                        </label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               placeholder="08xxxxxxxxxx" autocomplete="tel"
                               class="auth-input">
                    </div>

                    <button type="button" onclick="goToStep2()" class="btn-auth-primary">
                        Lanjut ke langkah 2 
                    </button>
                </div>

                {{-- ======================== STEP 2 ======================== --}}
                <div id="step-2" class="hidden">
                    <div class="mb-6 animate-form">
                        <p class="text-[11px] font-semibold tracking-[0.13em] uppercase mb-1"
                           style="color:#847567;">Langkah 2 dari 2</p>
                        <h1 class="font-playfair font-normal leading-[1.15]"
                            style="color:#231E1C;font-size:34px;">
                            Satu langkah<br><em>lagi</em>
                        </h1>
                        <p class="mt-1" style="color:#BEBBB9;font-size:13px;">
                            Buat password &amp; pilih peranmu
                        </p>
                    </div>

                    {{-- Password --}}
                    <div class="mb-4">
                        <label class="block text-[11.5px] font-semibold mb-1.5"
                               style="color:#847567;">Password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password" id="pw-reg"
                                   required autocomplete="new-password"
                                   placeholder="Min. 8 karakter"
                                   class="auth-input @error('password') is-invalid @enderror">
                            <button type="button" class="password-toggle"
                                    onclick="togglePwKey('pw-reg','reg1')"
                                    aria-label="Tampilkan password">
                                <svg id="eye-reg1-show" width="18" height="18" fill="none"
                                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="eye-reg1-hide" width="18" height="18" fill="none"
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

                    {{-- Konfirmasi Password --}}
                    <div class="mb-6">
                        <label class="block text-[11.5px] font-semibold mb-1.5"
                               style="color:#847567;">Konfirmasi password</label>
                        <div class="password-wrapper">
                            <input type="password" name="password_confirmation" id="pw-conf"
                                   required autocomplete="new-password"
                                   placeholder="Ulangi password"
                                   class="auth-input">
                            <button type="button" class="password-toggle"
                                    onclick="togglePwKey('pw-conf','reg2')"
                                    aria-label="Tampilkan konfirmasi">
                                <svg id="eye-reg2-show" width="18" height="18" fill="none"
                                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="eye-reg2-hide" width="18" height="18" fill="none"
                                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="hidden">
                                    <path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24M1 1l22 22"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-3">
                        <button type="button" onclick="goToStep1()" class="btn-ghost"
                                style="flex:0 0 auto;">
                             Kembali
                        </button>
                        <button type="submit" class="btn-auth-primary flex-1">
                            Daftar sekarang
                        </button>
                    </div>
                </div>

            </form>

            {{-- Google --}}
            <div class="or-divider mt-5"><span>atau daftar dengan</span></div>
            <a href="{{ route('auth.google') }}"  class="btn-auth-secondary flex items-center justify-center gap-2.5">
                <svg width="18" height="18" viewBox="0 0 24 24">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Lanjutkan dengan Google
            </a>

            {{-- Login link --}}
            <p class="text-center text-sm mt-6" style="color:#BEBBB9;">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-semibold hover:underline ml-1"
                   style="color:#231E1C;">Masuk di sini →</a>
            </p>

        </div>
    </div>

</div>

<script>

function togglePwKey(inputId, key) {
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

function goToStep2() {
    const name  = document.querySelector('[name="name"]').value.trim();
    const email = document.querySelector('[name="email"]').value.trim();
    if (!name || !email) {
        if (!name)  document.querySelector('[name="name"]').classList.add('is-invalid');
        if (!email) document.querySelector('[name="email"]').classList.add('is-invalid');
        return;
    }
    document.getElementById('step-1').classList.add('hidden');
    document.getElementById('step-2').classList.remove('hidden');

    const dot1 = document.getElementById('dot-1');
    const dot2 = document.getElementById('dot-2');
    dot1.classList.remove('active'); dot1.classList.add('done');
    dot1.innerHTML = '✓';
    dot2.classList.remove('pending'); dot2.classList.add('active');
    dot2.textContent = '2';
    document.getElementById('label-1').style.color = '#847567';
    document.getElementById('label-2').style.color = '#231E1C';
    document.getElementById('progress-line').style.width = '100%';
}

function goToStep1() {
    document.getElementById('step-2').classList.add('hidden');
    document.getElementById('step-1').classList.remove('hidden');

    const dot1 = document.getElementById('dot-1');
    const dot2 = document.getElementById('dot-2');
    dot1.classList.remove('done'); dot1.classList.add('active');
    dot1.textContent = '1';
    dot2.classList.remove('active'); dot2.classList.add('pending');
    dot2.textContent = '2';
    document.getElementById('label-1').style.color = '#231E1C';
    document.getElementById('label-2').style.color = '#BEBBB9';
    document.getElementById('progress-line').style.width = '0%';
}

@if ($errors->has('password'))
    goToStep2();
@endif
</script>
@endsection