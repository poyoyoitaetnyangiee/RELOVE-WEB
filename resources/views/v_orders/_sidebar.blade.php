{{-- ==============================
     SIDEBAR KIRI: Dashboard / Terjual / Dibeli
     ============================== --}}
<div class="w-44 flex-shrink-0">
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">

        {{-- Dashboard --}}
        <a href="{{ route('seller.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 text-sm transition-colors
               {{ (isset($type) && $type == 'dashboard')
                   ? 'bg-gray-100 font-semibold text-gray-900'
                   : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800' }}">
            <svg class="w-5 h-5 flex-shrink-0
                     {{ (isset($type) && $type == 'dashboard') ? 'text-gray-800' : 'text-gray-400' }}"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 13h4v8H3v-8zm7-7h4v15h-4V6zm7 4h4v11h-4V10z" />
            </svg>
            <span>Dashboard</span>
        </a>

        {{-- Terjual --}}
        <a href="{{ route('orders.index') }}"
           class="flex items-center gap-3 px-4 py-3 text-sm transition-colors
               {{ (isset($type) && $type == 'sales')
                   ? 'bg-gray-100 font-semibold text-gray-900'
                   : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800' }}">
            <svg class="w-5 h-5 flex-shrink-0
                     {{ (isset($type) && $type == 'sales') ? 'text-gray-800' : 'text-gray-400' }}"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Terjual</span>
        </a>

        {{-- Dibeli --}}
        <a href="{{ route('orders.purchases') }}"
           class="flex items-center gap-3 px-4 py-3 text-sm transition-colors
               {{ isset($type) && $type == 'purchases'
                   ? 'bg-gray-100 font-semibold text-gray-900'
                   : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800' }}">
            <svg class="w-5 h-5 flex-shrink-0
                     {{ (isset($type) && $type == 'purchases') ? 'text-gray-800' : 'text-gray-400' }}"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span>Dibeli</span>
        </a>

    </div>
</div>