@extends('v_layouts.admin')

@section('title', 'Data User')

@section('content')

    <div class="flex flex-wrap items-center justify-between gap-4 mb-2">
        <div>
            <h1 class="text-2xl font-bold font-playfair" style="color:var(--umbra);">Data User</h1>
            <p class="text-sm" style="color:var(--wicker);">Daftar seluruh user terdaftar di platform (read-only).</p>
        </div>
    </div>

    

    <form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama, email, atau nama toko..."
               class="input max-w-xs">

        <select name="type" class="input max-w-[160px]">
            <option value="">Semua Tipe</option>
            <option value="buyer" {{ request('type') === 'buyer' ? 'selected' : '' }}>Buyer</option>
            <option value="seller" {{ request('type') === 'seller' ? 'selected' : '' }}>Seller</option>
        </select>

        <button type="submit" class="btn-primary"><i class="fas fa-magnifying-glass mr-1"></i> Cari</button>

        @if(request('search') || request('type'))
            <a href="{{ route('admin.users') }}" style="background:var(--cautious-grey); color:var(--umbra); border-radius:9999px; padding:0.5rem 1.25rem; font-weight:600; font-size:0.875rem; display:flex; align-items:center;">Reset</a>
        @endif
    </form>

    <div class="bg-white rounded-2xl border overflow-x-auto" style="border-color:var(--border);">
        <table class="admin-table w-full">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Tipe</th>
                    <th>Kota</th>
                    <th>Bergabung</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shrink-0"
                                     style="background:var(--cautious-grey);color:var(--umbra);">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold truncate">{{ $user->name }}</p>
                                    @if($user->store_name)
                                        <p class="text-xs truncate" style="color:var(--wicker);">{{ $user->store_name }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td>
                            @if($user->role === 'admin')
                                <span class="badge badge-admin">admin</span>
                            @else
                                <span class="badge badge-{{ $user->is_seller ? 'seller' : 'buyer' }}">{{ $user->is_seller ? 'seller' : 'buyer' }}</span>
                            @endif
                        </td>
                        <td>{{ $user->city ?? '-' }}</td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10" style="color:var(--wicker);">Tidak ada user ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>

@endsection