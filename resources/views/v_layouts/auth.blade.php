<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') RE-LOVE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ============================================================
           COLOR PALETTE
           Silver Bird   #F9F4F0  — main bg / light surface
           Mindaro       #D6EF70  — accent / CTA
           Cautious Grey #E0D7D9  — card bg / subtle bg
           Grape Creme   #BEBBB9  — border / muted element
           Wicker Basket #847567  — secondary text / earthy warmth
           Umbra         #231E1C  — primary text / dark panel
        ============================================================ */
        :root {
            --silver-bird:   #F9F4F0;
            --mindaro:       #D6EF70;
            --mindaro-dark:  #b8d450;
            --cautious-grey: #E0D7D9;
            --grape-creme:   #BEBBB9;
            --wicker:        #847567;
            --umbra:         #231E1C;
            --umbra-80:      rgba(35,30,28,0.80);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: var(--silver-bird);
            color: var(--umbra);
        }

        .font-playfair { font-family: 'Playfair Display', serif; }

        /* ===== DARK PANEL (left side) ===== */
        .auth-panel-bg {
            background: var(--umbra);
            /* subtle texture: very faint dot grid */
            background-image:
                radial-gradient(circle, rgba(214,239,112,0.06) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        /* ===== INPUTS ===== */
        .auth-input {
            width: 100%;
            padding: 0.72rem 1rem;
            border: 1.5px solid var(--grape-creme);
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            font-weight: 400;
            color: var(--umbra);
            background: var(--silver-bird);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .auth-input:focus {
            outline: none;
            border-color: var(--mindaro-dark);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(214,239,112,0.30);
        }
        .auth-input.is-invalid {
            border-color: #C0392B;
            box-shadow: 0 0 0 3px rgba(192,57,43,0.10);
        }
        .auth-input::placeholder { color: var(--grape-creme); }

        /* ===== PRIMARY BUTTON (Mindaro) ===== */
        .btn-auth-primary {
            width: 100%;
            padding: 0.78rem 1.5rem;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: 0.01em;
            cursor: pointer;
            border: none;
            background: var(--mindaro);
            color: var(--umbra);
            box-shadow: 0 4px 20px rgba(214,239,112,0.40);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-auth-primary:hover {
            background: var(--mindaro-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(214,239,112,0.50);
        }
        .btn-auth-primary:active { transform: translateY(0); }

        /* ===== SECONDARY BUTTON ===== */
        .btn-auth-secondary {
            width: 100%;
            padding: 0.78rem 1.5rem;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            background: white;
            color: var(--umbra);
            border: 1.5px solid var(--grape-creme);
            transition: all 0.2s ease;
        }
        .btn-auth-secondary:hover {
            background: var(--cautious-grey);
            border-color: var(--wicker);
        }

        /* ===== GHOST BUTTON (back button on step 2) ===== */
        .btn-ghost {
            padding: 0.78rem 1.25rem;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            background: var(--cautious-grey);
            color: var(--wicker);
            border: 1.5px solid var(--grape-creme);
            transition: all 0.2s ease;
        }
        .btn-ghost:hover {
            background: var(--grape-creme);
            color: var(--umbra);
        }

        /* ===== PRODUCT CARD (panel decoration) ===== */
        .product-card-deco {
            background: rgba(249,244,240,0.07);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(249,244,240,0.14);
            border-radius: 16px;
            padding: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.35);
        }

        /* ===== STAT BADGE ===== */
        .stat-badge {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 9999px;
            background: rgba(249,244,240,0.07);
            border: 1px solid rgba(249,244,240,0.12);
            backdrop-filter: blur(8px);
        }

        /* ===== ORB ===== */
        .orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(70px);
            pointer-events: none;
        }

        /* ===== STEP INDICATOR ===== */
        .step-dot {
            width: 28px; height: 28px;
            border-radius: 9999px;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .step-dot.active  { background: var(--mindaro); color: var(--umbra); }
        .step-dot.done    { background: var(--wicker);  color: #fff; }
        .step-dot.pending { background: var(--cautious-grey); color: var(--grape-creme); }

        .step-line {
            flex: 1; height: 2px;
            background: var(--cautious-grey);
            border-radius: 999px; overflow: hidden; margin: 0 4px;
        }
        .step-line-fill {
            height: 100%;
            background: var(--mindaro);
            width: 0%;
            border-radius: 999px;
            transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ===== ROLE CARDS ===== */
        .role-card {
            cursor: pointer;
            border: 2px solid var(--grape-creme);
            border-radius: 14px;
            padding: 14px 8px;
            text-align: center;
            transition: all 0.2s ease;
            background: white;
        }
        .role-card:hover {
            border-color: var(--wicker);
            background: var(--cautious-grey);
        }
        .role-card.active {
            border-color: var(--mindaro-dark);
            background: rgba(214,239,112,0.18);
        }
        .role-card .role-icon  { font-size: 1.4rem; margin-bottom: 4px; }
        .role-card .role-label { font-size: 0.72rem; font-weight: 600; color: var(--wicker); }
        .role-card.active .role-label { color: var(--umbra); }

        /* ===== PASSWORD TOGGLE ===== */
        .password-wrapper { position: relative; }
        .password-toggle {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            cursor: pointer; color: var(--grape-creme);
            background: none; border: none; padding: 0;
            transition: color 0.2s;
        }
        .password-toggle:hover { color: var(--wicker); }

        /* ===== OR DIVIDER ===== */
        .or-divider {
            display: flex; align-items: center; gap: 12px; margin: 18px 0;
        }
        .or-divider::before, .or-divider::after {
            content: ''; flex: 1; height: 1px; background: var(--cautious-grey);
        }
        .or-divider span {
            font-size: 0.72rem; color: var(--grape-creme); font-weight: 500; white-space: nowrap;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes floatUp   { 0%,100%{transform:translateY(0)   rotate(-1deg)} 50%{transform:translateY(-14px) rotate(1deg)} }
        @keyframes floatDown { 0%,100%{transform:translateY(0)   rotate(1deg)}  50%{transform:translateY(14px)  rotate(-1deg)} }
        @keyframes floatSide { 0%,100%{transform:translateX(0)}  50%{transform:translateX(10px) translateY(-6px)} }
        @keyframes pulseOrb  { 0%,100%{opacity:0.25} 50%{opacity:0.55} }
        @keyframes fadeInUp  { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        @keyframes slideLeft { from{opacity:0;transform:translateX(-20px)} to{opacity:1;transform:translateX(0)} }

        .float-1 { animation: floatUp   6s ease-in-out infinite; }
        .float-2 { animation: floatDown 7.5s ease-in-out infinite; animation-delay:.8s; }
        .float-3 { animation: floatSide 8s ease-in-out infinite;   animation-delay:1.6s; }
        .float-4 { animation: floatUp   5.5s ease-in-out infinite; animation-delay:.3s; }
        .orb     { animation: pulseOrb  5s ease-in-out infinite; }

        .animate-form  { animation: fadeInUp  0.45s cubic-bezier(.4,0,.2,1) both; }
        .animate-panel { animation: slideLeft 0.55s cubic-bezier(.4,0,.2,1) both; }

        .stagger-1 { animation-delay: 0.05s; }
        .stagger-2 { animation-delay: 0.10s; }
        .stagger-3 { animation-delay: 0.15s; }
        .stagger-4 { animation-delay: 0.20s; }
        .stagger-5 { animation-delay: 0.25s; }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>