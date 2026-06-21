<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }

        :root {
            --mindaro:       #D6EF70;
            --mindaro-dark:  #b8d450;
            --cautious-grey: #E0D7D9;
            --grape-creme:   #BEBBB9;
            --wicker:        #847567;
            --umbra:         #231E1C;
            --border:        #E0D7D9;
        }

        html { scroll-behavior: smooth; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1rem;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            color: #BEBBB9;
            transition: all 0.15s ease;
            text-decoration: none;
        }
        .sidebar-link:hover {
            background: rgba(214,239,112,0.08);
            color: #F9F4F0;
        }
        .sidebar-link.active {
            background: var(--mindaro);
            color: var(--umbra);
        }
        .sidebar-link .menu-icon {
            font-size: 16px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }
        .badge-admin   { background: rgba(214,239,112,0.18); color: #5a6e00; border: 1px solid rgba(214,239,112,0.4); }
        .badge-seller  { background: #e0edff; color: #1d4ed8; }
        .badge-buyer   { background: #f1f5f9; color: #475569; }
        .badge-available { background: #f0fdf4; color: #15803d; }
        .badge-sold       { background: #fff7ed; color: #c2410c; }
        .badge-inactive   { background: #fff1f5; color: #be185d; }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .stat-card:hover { box-shadow: 0 12px 24px rgba(0,0,0,0.06); transform: translateY(-2px); }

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
        }
        .btn-primary:hover { background-color: var(--mindaro-dark); }

        .input {
            width: 100%;
            padding: 0.6rem 0.875rem;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 0.875rem;
            color: var(--umbra);
            background: white;
        }
        .input:focus { outline: none; border-color: var(--mindaro); box-shadow: 0 0 0 3px rgba(214,239,112,0.2); }

        .alert {
            border-radius: 12px;
            padding: 0.85rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .alert-error   { background: #fff1f5; border: 1px solid #fecdd3; color: #be185d; }

        table.admin-table th {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--wicker);
            font-weight: 700;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }
        table.admin-table td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border);
            font-size: 0.875rem;
            color: var(--umbra);
        }
        table.admin-table tr:hover td { background: #FAFAF9; }
    </style>
    @stack('styles')
</head>
<body style="background:#F9F4F0;" class="text-gray-900 antialiased">

    <div class="flex min-h-screen">

        {{-- Sidebar Desktop --}}
        <aside class="hidden lg:flex flex-col w-64 shrink-0" style="background:#231E1C;">
            <div class="px-6 py-6 flex items-center gap-2">
                <span>💚</span>
                <span class="text-lg font-bold tracking-tight" style="color:#F9F4F0;">RE-LOVE</span>
                <span class="badge badge-admin ml-1">Monitoring</span>
            </div>

            <nav class="flex-1 px-4 py-2 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">🏠</span> Dashboard
                </a>
                <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <span class="menu-icon">👥</span> Data User
                </a>
                <a href="{{ route('admin.products') }}" class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <span class="menu-icon">🛍️</span> Data Produk
                </a>
                <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <span class="menu-icon">📊</span> Data Laporan
                </a>

                
            </nav>

            <div class="px-4 py-5" style="border-top:1px solid rgba(249,244,240,0.08);">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm"
                         style="background:var(--mindaro);color:var(--umbra);">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate" style="color:#F9F4F0;">{{ auth()->user()->name }}</p>
                        <p class="text-xs truncate" style="color:#847567;">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="sidebar-link w-full justify-start" style="padding-left:0; background:none; border:none; cursor:pointer;">
                        <span class="menu-icon">🚪</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">

            {{-- Header Mobile --}}
            <header class="lg:hidden flex items-center justify-between px-4 py-4" style="background:#231E1C;">
                <span class="text-lg font-bold" style="color:#F9F4F0;">RE-LOVE Admin</span>
                <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" style="color:#F9F4F0; background:none; border:none; cursor:pointer; font-size:22px;">
                    ☰
                </button>
            </header>

            {{-- Menu Mobile --}}
            <div id="mobileMenu" class="hidden lg:hidden px-4 py-3 space-y-1" style="background:#231E1C;">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="menu-icon">🏠</span> Dashboard
                </a>
                <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <span class="menu-icon">👥</span> Data User
                </a>
                <a href="{{ route('admin.products') }}" class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <span class="menu-icon">🛍️</span> Data Produk
                </a>
                <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
                    <span class="menu-icon">📊</span> Data Laporan
                </a>
                <a href="{{ url('/dashboard') }}" class="sidebar-link">
                    <span class="menu-icon">◀️</span> Kembali ke Situs
                </a>
            </div>

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-8">
                @if(session('success'))
                    <div class="alert alert-success mb-5">
                        ✅ {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error mb-5">
                        ❌ {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>