<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Kopi Kenangan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
      :root{
        --brown:#8b5e3c;
        --brown-600:#6f472f;
        --latte:#e7d5c7;
        --latte-50:#f7efe9;
        --bg:#ffffff; /* content background */
        --bg-soft:#fbf7f2; /* soft latte */
        --text:#111827;
        --muted:#6b7280;
        --border:#e7d5c7;
      }
      .logo-script{ font-family: 'Great Vibes', cursive; letter-spacing: .5px; font-size:1.6rem; }
      .elegant-serif{ font-family: 'Playfair Display', serif; letter-spacing:.2px; }
      /* Layout */
      .admin-wrap{ display:flex; min-height:100vh; background: var(--bg-soft); }
      .admin-sidebar{ width:250px; background:#ffffff; color:#1f2937; padding:18px 14px; display:flex; flex-direction:column; gap:10px; border-right:1px solid var(--border); border-top-right-radius:16px; border-bottom-right-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,.06); }
      .admin-brand{ display:flex; flex-direction:column; align-items:center; justify-content:center; gap:4px; padding:12px 10px; text-align:center; margin-bottom:4px; }
      .admin-brand .title{ font-weight:800; font-size:20px; color:var(--brown-600); line-height:1.1; }
      .admin-brand small{ color:#6b7280; margin-top:6px; }
      .nav-caption{ color:#6b7280; font-size:.9rem; margin:0 auto 8px auto; text-align:center; font-weight:600; font-family: 'Playfair Display', serif; }
      .admin-nav{ display:flex; flex-direction:column; gap:6px; }
      .admin-nav a{ display:flex; align-items:center; gap:10px; padding:10px 12px; color:#1f2937; text-decoration:none; border-radius:10px; transition: all .15s ease; }
      .admin-nav a:hover{ background:var(--latte-50); }
      .admin-nav a.active{ background:linear-gradient(135deg, var(--latte-50), #fff); border:1px solid var(--border); color:#111827; font-weight:700; }
      .sidebar-footer{ margin-top:auto; padding:8px 4px; }
      .admin-content{ flex:1; padding:22px; background: var(--bg-soft); color:var(--text); border-left:1px solid var(--border); }
      .page-head{ display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; }
      .page-title{ font-weight:800; font-size:30px; color:var(--brown-600); font-family: 'Playfair Display', serif; letter-spacing:.2px; }
      .table thead th{ font-family: 'Playfair Display', serif; letter-spacing:.2px; }
      .admin-card{ background:#fff; border:1px solid var(--border); border-radius:16px; box-shadow:0 18px 40px rgba(2,6,23,.08); color:var(--text); }
      .btn-primary{ background: linear-gradient(135deg, var(--brown), var(--brown-600)); border:0; box-shadow:0 10px 22px rgba(0,0,0,.18); border-radius:12px; color:#fff; font-weight:700; }
      .btn-primary:hover{ filter:brightness(1.05); }
      .btn-pill{ border-radius:999px; }
      .table-wrap{ background:#fff; border:1px solid var(--border); border-radius:16px; box-shadow:0 18px 40px rgba(2,6,23,.08); overflow:hidden; }
      .table{ margin:0; color:var(--text); }
      .table thead th{ background:#fff8ee; border-color:var(--border); color:#374151; font-weight:700; }
      .table tbody td, .table tbody th{ border-color:var(--border); }
      .table tbody tr:hover{ background:#fffdf8; }
    </style>
</head>
<body>
<div class="admin-wrap">
  <aside class="admin-sidebar">
    <div class="admin-brand">
      <div style="display:flex;flex-direction:column;line-height:1.1">
        <span class="logo-script" style="font-size:1.6rem; color:var(--brown-600);">Kopi Kenangan</span>
      </div>
    </div>
    <div class="nav-caption">Admin Panel</div>
    <nav class="admin-nav">
      @auth
        @if(auth()->user()->role === 'admin')
          <a href="{{ route('admin.menus.index') }}" class="@if(request()->routeIs('admin.menus.*')) active @endif">
            📋 Menu Management
          </a>
          <a href="{{ route('admin.categories.index') }}" class="@if(request()->routeIs('admin.categories.*')) active @endif">
            🗂️ Categories
          </a>
          <a href="{{ route('admin.users.index') }}" class="@if(request()->routeIs('admin.users.*')) active @endif">
            👥 User Management
          </a>
          <a href="{{ route('admin.logs.index') }}" class="@if(request()->routeIs('admin.logs.*')) active @endif">
            🧾 Activity Logs
          </a>
        @elseif(auth()->user()->role === 'kasir')
          <a href="{{ route('kasir.orders.index') }}" class="@if(request()->routeIs('kasir.orders.index')) active @endif">🧾 Daftar Pesanan</a>
          <a href="{{ route('kasir.orders.create') }}" class="@if(request()->routeIs('kasir.orders.create')) active @endif">➕ Buat Pesanan</a>
        @elseif(auth()->user()->role === 'chef')
          <a href="{{ route('chef.orders.index') }}" class="active">👨‍🍳 Orders (Chef)</a>
        @elseif(auth()->user()->role === 'manager')
          <a href="{{ route('manager.reports.index') }}" class="active">📈 Reports</a>
        @endif
      @endauth
      <div class="mt-2 px-1">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-100 btn btn-primary">Logout</button>
        </form>
      </div>
    </nav>
    <div class="sidebar-footer"></div>
  </aside>
  {{-- Sidebar user box removed (agar Logout tidak dobel) --}}

  <section class="admin-content">
    <!-- Top header bar -->
    <div class="admin-card mb-3 p-3 d-flex flex-wrap align-items-center gap-2 justify-content-between" style="background:#fff;">
      <div class="d-flex align-items-center gap-3">
        <h1 class="m-0 page-title">@yield('page_title', 'Dashboard')</h1>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        @yield('page_actions')
      </div>
    </div>

    @if (session('success'))
      <div class="alert alert-success admin-card p-3">{{ session('success') }}</div>
    @endif
    @yield('content')
  </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
