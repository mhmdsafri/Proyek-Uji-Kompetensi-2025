@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="section">
        <div class="cards">
            <div class="card">
                <div class="label">Status</div>
                <div class="value">You're logged in!</div>
            </div>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.categories.index') }}" class="card" style="text-decoration:none; color:inherit;">
                    <div class="label">Admin</div>
                    <div class="value">Kategori</div>
                    <div class="label">Kelola kategori menu</div>
                </a>
                <a href="{{ route('admin.menus.index') }}" class="card" style="text-decoration:none; color:inherit;">
                    <div class="label">Admin</div>
                    <div class="value">Menu</div>
                    <div class="label">Kelola menu & gambar</div>
                </a>
                <a href="{{ route('admin.users.index') }}" class="card" style="text-decoration:none; color:inherit;">
                    <div class="label">Admin</div>
                    <div class="value">Users</div>
                    <div class="label">Kelola akun & role</div>
                </a>
                <a href="{{ route('admin.logs.index') }}" class="card" style="text-decoration:none; color:inherit;">
                    <div class="label">Admin</div>
                    <div class="value">Logs</div>
                    <div class="label">Aktivitas sistem</div>
                </a>
            @elseif(auth()->user()->role === 'kasir')
                <a href="{{ route('kasir.orders.index') }}" class="card" style="text-decoration:none; color:inherit;">
                    <div class="label">Kasir</div>
                    <div class="value">Pesanan</div>
                    <div class="label">Kelola pesanan & pembayaran</div>
                </a>
            @elseif(auth()->user()->role === 'chef')
                <a href="{{ route('chef.orders.index') }}" class="card" style="text-decoration:none; color:inherit;">
                    <div class="label">Chef</div>
                    <div class="value">Pesanan</div>
                    <div class="label">Siapkan & tandai selesai</div>
                </a>
            @elseif(auth()->user()->role === 'manager')
                <a href="{{ route('manager.reports.index') }}" class="card" style="text-decoration:none; color:inherit;">
                    <div class="label">Manager</div>
                    <div class="value">Laporan</div>
                    <div class="label">Penjualan & Keuangan + PDF</div>
                </a>
            @endif
        </div>
    </div>

    @isset($menus)
        <div class="section">
            <div class="card" style="padding: 14px 16px;">
                <div class="label" style="margin-bottom:10px; color:#6b4b33;">Semua Menu</div>
                <div class="cards" style="gap:12px; grid-template-columns: repeat(auto-fill, minmax(180px,1fr));">
                    @foreach($menus as $menu)
                        <div class="card" style="padding:0; overflow:hidden;">
                            @if($menu->image)
                                <img src="{{ asset('storage/'.$menu->image) }}" alt="{{ $menu->name }}" style="width:100%; height:120px; object-fit:cover; display:block;">
                            @else
                                <div style="width:100%; height:120px; background:#f3f4f6;"></div>
                            @endif
                            <div style="padding:10px 12px;">
                                <div class="label" style="font-size:11px;">{{ $menu->category?->name }}</div>
                                <div class="value" style="font-size:15px; margin-top:4px;">{{ $menu->name }}</div>
                                @if($menu->description)
                                    <div class="label" style="margin-top:4px;">{{ \Illuminate\Support\Str::limit($menu->description, 90) }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endisset
@endsection
