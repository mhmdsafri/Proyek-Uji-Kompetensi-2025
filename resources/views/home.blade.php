@extends('public.layouts.app')


@section('content')
  <div class="hero mb-4 position-relative">
    <div class="hero-overlay"></div>
    <div class="container py-5 hero-content d-flex justify-content-center text-center">
      <div class="hero-content-inner mx-auto" style="max-width: 540px;">
        <div class="welcome-box">
          <h1 class="welcome-title display-5 mb-1">Selamat datang di Kopi Kenangan</h1>
          <p class="welcome-subtitle lead mb-3">Kopi Kenangan lahir dari kerinduan</p>
          <form action="{{ route('public.menu') }}" method="get" class="hero-search w-100">
            <span class="search-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </span>
            <div class="input-group">
              <input type="text" name="q" class="form-control" placeholder="Cari menu..." aria-label="Cari menu">
              <button class="btn btn-green" type="submit">Cari</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="container mb-5">
    <h3 class="reco-title mb-2">Apa yang enak hari ini?</h3>
    <p class="reco-subtitle">Jelajahi koleksi menu populer, favorit pelanggan, dan penawaran terbaik di sekitar kamu.</p>
  </div>

  @isset($allMenus)
    <div class="container">
      <div class="row g-3">
        @foreach($allMenus as $menu)
          <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <div class="card h-100 border-0 shadow-sm menu-card position-relative">
              @if($menu->image)
                <img src="{{ asset('storage/'.$menu->image) }}" class="menu-img" alt="{{ $menu->name }}">
              @else
                <div class="bg-light menu-img"></div>
              @endif
              @guest
                <a href="{{ route('login') }}" class="stretched-link" aria-label="Masuk untuk melihat menu {{ $menu->name }}"></a>
              @endguest
              <div class="card-body d-flex flex-column menu-card-body">
                <div class="small text-muted">{{ $menu->category?->name }}</div>
                <h5 class="card-title mt-1">{{ $menu->name }}</h5>
                @if($menu->description)
                  <p class="card-text small text-muted">{{ \Illuminate\Support\Str::limit($menu->description, 120) }}</p>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endisset
@endsection
