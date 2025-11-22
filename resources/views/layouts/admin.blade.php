<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin')</title>
    <style>
        :root{
            --brown:#8b5e3c; --brown-2:#d0a276; --latte:#f7efe7; --ink:#0d0d0d; --bg:#faf6f2;
        }
        html,body{ margin:0; height:100%; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Helvetica, Arial, "Noto Sans"; background: var(--bg); color:#1f2937; }
        .layout{ display:grid; grid-template-columns: 250px 1fr; grid-template-rows: 64px 1fr; min-height:100vh; }
        .topbar{ grid-column: 1 / -1; display:flex; align-items:center; justify-content:space-between; padding:0 16px; background: linear-gradient(90deg, var(--latte), #fff); border-bottom:1px solid #eee; }
        .nav a:hover{ background: rgba(208,162,118,.12); color: var(--brown); }
        .nav a.active{ background: rgba(208,162,118,.18); color: var(--brown); font-weight:600; }
        .nav a:active{ background: rgba(208,162,118,.18); color: var(--brown); }
        .nav a:hover .ico{ opacity:1; }
        .nav a:active .ico{ opacity:1; }
        .nav .ico{ width:18px; height:18px; opacity:.9; }
        .content{ padding:20px; }
        .cards{ display:grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap:16px; }
        .card{ background:#fff; border:1px solid #eee; border-radius:16px; padding:16px; box-shadow:0 6px 18px rgba(0,0,0,.04); }
        .card .label{ color:#6b7280; font-size:12px; }
        .card .value{ font-size:22px; font-weight:800; color:#1f2937; margin-top:4px; }
        .section{ margin-top:20px; }
        .table{ width:100%; border-collapse:separate; border-spacing:0; overflow:hidden; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.04); }
        .table th{ background: var(--latte); text-align:left; font-size:13px; color:#6b4b33; padding:12px 14px; }
        .table td{ background:#fff; padding:12px 14px; border-top:1px solid #f2ece6; font-size:14px; }
        .footer{ padding:16px; color:#9ca3af; font-size:12px; text-align:center; }
        /* Dark mode */
        [data-theme="dark"]{ --bg:#0f0f10; color:#e5e7eb; }
        [data-theme="dark"] .topbar{ background: linear-gradient(90deg, #151515, #1c1c1d); border-color:#252525; }
        [data-theme="dark"] .sidebar{ background: linear-gradient(180deg, #151515, #1b1b1b); border-color:#252525; }
        [data-theme="dark"] .nav a{ color:#c9cbd1; }
        [data-theme="dark"] .card{ background:#141417; border-color:#232327; box-shadow: 0 6px 18px rgba(0,0,0,.35); }
        [data-theme="dark"] .table th{ background:#1d1d21; color:#e9d7c3; }
        [data-theme="dark"] .table td{ background:#141417; border-color:#232327; }
        @media (max-width: 900px){ .layout{ grid-template-columns: 1fr; grid-template-rows: 64px auto 1fr; } .sidebar{ grid-row:auto; grid-column:1/-1; display:flex; overflow:auto; } .nav{ display:flex; gap:8px; } .content{ padding:16px; } }
    </style>
</head>
<body>
<div class="layout">
    <div class="topbar">
        <div class="brand"><span class="dot"></span> Admin Cafe</div>
        <div class="actions">
            <button id="toggle-theme" class="btn" type="button">Toggle Theme</button>
            <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn" type="submit">Logout</button></form>
        </div>
    </div>
    <aside class="sidebar">
        <nav class="nav">
            <div class="title">Main</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 13h8V3H3z"></path><path d="M13 21h8V8h-8z"></path><path d="M13 8H3v13h10z"></path></svg>
                <span>Dashboard</span>
            </a>
            @if(auth()->user()?->role === 'admin')
                <a href="{{ route('admin.categories.index') }}">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <span>Kategori</span>
                </a>
                <a href="{{ route('admin.menus.index') }}">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M3 12h18"></path><path d="M3 18h18"></path></svg>
                    <span>Menu</span>
                </a>
                <a href="{{ route('admin.users.index') }}">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-3-3.87"></path><path d="M4 21v-2a4 4 0 0 1 3-3.87"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <span>Users</span>
                </a>
                <a href="{{ route('admin.logs.index') }}">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    <span>Logs</span>
                </a>
            @endif
            @if(auth()->user()?->role === 'kasir')
                <a href="{{ route('kasir.orders.index') }}">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 12.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    <span>Pesanan</span>
                </a>
            @endif
            @if(auth()->user()?->role === 'chef')
                <a href="{{ route('chef.orders.index') }}">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C8 2 5 5 5 9c0 2 .9 3.8 2.3 5H7v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-5h-.3A7 7 0 0 0 19 9c0-4-3-7-7-7z"/></svg>
                    <span>Pesanan</span>
                </a>
            @endif
            @if(auth()->user()?->role === 'manager')
                <a href="{{ route('manager.reports.index') }}">
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 13l3 3 7-7"/></svg>
                    <span>Laporan</span>
                </a>
            @endif
        </nav>
    </aside>
    <main class="content">
        @yield('content')
        <div class="footer">Copyright © {{ date('Y') }} CaffeCoffe. All rights reserved.</div>
    </main>
</div>
<script>
  const btn = document.getElementById('toggle-theme');
  if (btn) {
    const k = 'admin-theme';
    const saved = localStorage.getItem(k);
    if (saved === 'dark') document.documentElement.setAttribute('data-theme','dark');
    btn.addEventListener('click', () => {
      const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
      if (isDark) { document.documentElement.removeAttribute('data-theme'); localStorage.setItem(k,'light'); }
      else { document.documentElement.setAttribute('data-theme','dark'); localStorage.setItem(k,'dark'); }
    });
  }
</script>
</body>
</html>
