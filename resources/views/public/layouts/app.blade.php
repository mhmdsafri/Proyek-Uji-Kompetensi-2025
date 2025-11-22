<!DOCTYPE html>
<html lang="id">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Kopi Kenangan')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Script-like logo font + elegant serif for headings/lead -->
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      /* Coffee theme: Brown → Black → White */
      --bg:#fcf9f6; /* warm light background */
      --green:#8b5e3c; /* primary becomes coffee brown */
      --green-700:#0b0b0b; /* deep black accent */
      --green-50:#f3e8e1; /* pale latte */
      --text:#0f172a;
      --muted:#64748b;
      --card:#ffffff;
    }
    body{ background:var(--bg); color:var(--text); }
    .navbar{ background:#ffffff !important; border-bottom:1px solid #e7d5c7 !important; }
    .navbar .navbar-brand{ color:var(--green) !important; }
    .navbar .nav-link{ color:#111827; }
    .navbar .nav-link.active{ color:var(--green) !important; font-weight:600; border-bottom:2px solid var(--green); }
    .btn-green{ background:linear-gradient(135deg, var(--green), var(--green-700)); color:#fff; border:1px solid var(--green); }
    .btn-green:hover{ background:linear-gradient(135deg, var(--green-700), var(--green)); color:#fff; border-color:var(--green-700); }
    .btn-outline-muted{ border:1px solid #e5e7eb; color:#111827; background:#fff; }
    .btn-outline-muted:hover{ background:#f3f4f6; }
    .hero { background: linear-gradient(135deg, #8b5e3c 0%, #0b0b0b 55%, #ffffff 100%); min-height: 340px; color: #fff; border-radius: 16px; position: relative; overflow: hidden; box-shadow: 0 8px 24px rgba(0,0,0,.08); }
    .hero-overlay { position:absolute; inset:0; background: radial-gradient(1200px 300px at -10% 120%, rgba(255,255,255,.20), rgba(255,255,255,0)); }
    .hero-content { position: relative; z-index: 2; color:#fff; }
    .hero-content-inner{ max-width: 880px; margin-inline: auto; }
    .welcome-title{ display:block; color:#ffffff; text-shadow: 0 2px 10px rgba(0,0,0,.25); font-weight:800; }
    .welcome-subtitle{ display:block; color:rgba(255,255,255,.95); font-size:1.05rem; line-height:1.7; }
    .welcome-actions { display:none; }
    .brand-pill { background:var(--green-50); color:var(--green); display:inline-flex; align-items:center; gap:.5rem; padding:.35rem .75rem; border-radius:999px; font-weight:600; border:1px solid #e7d5c7; }
    .category-chip{ border:1px solid #e5e7eb; border-radius:999px; padding:.35rem .9rem; display:inline-block; margin:.25rem; font-size:.92rem; background:#fff; color:#111827; text-decoration:none; font-weight:600; }
    .category-chip.active{ background:linear-gradient(135deg, var(--green), var(--green-700)); color:#fff; border-color:transparent; box-shadow:0 4px 12px rgba(11,11,11,.25); }
    /* Pretty hero search */
    .hero-search { max-width:720px; margin-inline:auto; position:relative; }
    .hero-search .form-control{ height:52px; border-radius:999px; padding-left:48px; border:1px solid #e7d5c7; box-shadow:0 6px 18px rgba(139,94,60,.15); }
    .hero-search .btn{ height:52px; border-radius:999px; padding-inline:22px; font-weight:600; box-shadow:0 6px 18px rgba(11,11,11,.18); }
    .hero-search .search-icon{ position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#9ca3af; }
    /* Standardized menu card styles */
    .menu-card{ overflow:hidden; }
    .menu-img{ height:200px; object-fit:cover; width:100%; }
    .menu-price { color:var(--green); font-weight:700; }
    .menu-card-body .small.text-muted{ color:#64748b !important; }
    .menu-card .card-title{ font-family: 'Playfair Display', serif; font-weight:600; letter-spacing:.2px; }
    .footer { background:#0f172a; color:#cbd5e1; padding:30px 0; margin-top:56px; }
    .footer a{ color:#e2e8f0; text-decoration:none; }
    .footer p{ color:#ffffff; }
    .logo-script{ font-family: 'Great Vibes', cursive; letter-spacing: .5px; font-size: 1.6rem; }
    .btn-login{ font-family: inherit; letter-spacing:.3px; font-weight:600; border-radius:999px; transition: all .2s ease; box-shadow:0 8px 18px rgba(139,94,60,.25); }
    /* Elegant typography helpers */
    .elegant-title{ font-family: 'Playfair Display', serif; letter-spacing:.3px; }
    .elegant-lead{ font-family: 'Playfair Display', serif; font-weight:500; font-size:1.08rem; line-height:1.8; max-width:62ch; }
    @media (min-width: 768px){
      .elegant-lead{ font-size:1.2rem; }
      .welcome-subtitle{ font-size:1.15rem; }
    }
    /* History section */
    .history-section{ background:#fff; border-radius:16px; box-shadow: 0 8px 24px rgba(0,0,0,.06); border:1px solid #bfdbfe; }
    .history-section h3{ color: var(--green-700); font-weight: 700; }
    .social a{ width:36px; height:36px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; border:1px solid #f5d0ea; color:#ec4899; background:#fff; margin-right:8px; text-decoration:none; }
    .social a:hover{ background:#fdf2f8; }
    /* Favorite menu cards */
    .fav-card{ border:1px solid #f1f5f9; border-radius:14px; box-shadow:0 4px 14px rgba(2,6,23,.06); overflow:hidden; background:#fff; }
    .fav-card .info{ padding:14px; }
    .fav-card .thumb{ width:140px; height:100%; object-fit:cover; }
    .fav-price{ font-weight:800; color:var(--green); }
    .fav-plus{ position:absolute; right:10px; bottom:10px; width:34px; height:34px; border-radius:50%; display:flex; align-items:center; justify-content:center; background:#fff; border:1px solid #e5e7eb; box-shadow:0 4px 12px rgba(0,0,0,.12); }
    .fav-plus:hover{ background:#f8fafc; }
    .fav-stock{ position:absolute; right:10px; bottom:10px; background:linear-gradient(135deg, var(--green), var(--green-700)); color:#fff; padding:6px 10px; border-radius:999px; font-weight:600; font-size:.85rem; box-shadow:0 4px 12px rgba(0,0,0,.12); }
    .fav-card h5{ font-family: 'Playfair Display', serif; font-weight:600; letter-spacing:.2px; }
    /* About page cards */
    .about-card{ background:#fff; border:1px solid #e7d5c7; border-radius:16px; box-shadow:0 12px 28px rgba(0,0,0,.06); padding:22px; }
    .info-list{ list-style:none; padding:0; margin:0; }
    .info-list li{ display:flex; align-items:flex-start; gap:10px; padding:10px 0; border-bottom:1px dashed #e7d5c7; }
    .info-list li:last-child{ border-bottom:0; }
    .icon-circle{ width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg, var(--green), var(--green-700)); color:#fff; box-shadow:0 6px 14px rgba(0,0,0,.12); }
    /* Best sellers */
    .best-title{ color:#8b5e3c; font-weight:800; }
    .best-wrap{ display:flex; gap:14px; overflow-x:auto; padding-bottom:6px; }
    .best-item{ min-width:220px; background:#fff; border:1px solid #e7d5c7; border-radius:16px; box-shadow:0 10px 24px rgba(0,0,0,.06); overflow:hidden; }
    .best-item img{ width:100%; height:120px; object-fit:cover; }
    .best-item .body{ padding:12px; }
    /* Rekomendasi grid */
    .reco-title{ font-weight:800; font-size:28px; text-align:center; color:#0f172a; }
    .reco-subtitle{ text-align:center; color:#64748b; max-width:70ch; margin:0 auto 16px; }
    .reco-card{ border:1px solid #e7d5c7; border-radius:16px; overflow:hidden; box-shadow:0 12px 28px rgba(0,0,0,.06); background:#fff; }
    .reco-card img{ width:100%; height:160px; object-fit:cover; }
    .reco-card .body{ padding:12px; }
    .reco-badge{ display:inline-flex; align-items:center; gap:6px; background:#fff; border:1px solid #e5e7eb; border-radius:999px; padding:4px 8px; font-weight:600; box-shadow:0 4px 12px rgba(0,0,0,.06); }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg border-bottom sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold logo-script" href="/">Kopi Kenangan</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link @if(request()->routeIs('home')) active @endif" href="{{ route('home') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link @if(request()->routeIs('public.menu')) active @endif" href="{{ route('public.menu') }}">Menu</a></li>
        <li class="nav-item"><a class="nav-link @if(request()->routeIs('public.about')) active @endif" href="{{ route('public.about') }}">Tentang</a></li>
      </ul>
      <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
        @guest
          <li class="nav-item"><a class="btn btn-green px-3 btn-login" href="{{ route('login') }}">Login</a></li>
        @else
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">{{ auth()->user()->name }}</a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}" class="px-3 py-1">
                  @csrf
                  <button class="btn btn-outline-danger btn-sm w-100">Logout</button>
                </form>
              </li>
            </ul>
          </li>
        @endguest
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
  @yield('content')
</div>

@hasSection('footer')
  <footer class="footer">
    <div class="container">
      @yield('footer')
    </div>
  </footer>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
