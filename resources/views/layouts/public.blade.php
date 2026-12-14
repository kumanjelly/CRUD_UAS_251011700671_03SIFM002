<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .brand-accent { color: #fbbf24; }
        .page-header { background: linear-gradient(135deg, #0f172a, #4338ca); color: #fff; padding: 60px 0; }
        .film-card { transition: transform .2s, box-shadow .2s; }
        .film-card:hover { transform: translateY(-6px); box-shadow: 0 10px 25px rgba(0,0,0,.2); }
        .poster { height: 360px; object-fit: cover; }
        .slide { position: relative; min-height: 480px; color: #fff; overflow: hidden; display: flex; align-items: center; background: #0f172a; }
        .slide-bg { position: absolute; inset: 0; background-size: cover; background-position: center; filter: blur(18px) brightness(.4); transform: scale(1.15); }
        .slide .container { position: relative; z-index: 1; padding-top: 40px; padding-bottom: 60px; }
        .slide-poster { max-height: 380px; border-radius: .6rem; box-shadow: 0 15px 35px rgba(0,0,0,.5); }
        .stat { border-right: 1px solid rgba(255,255,255,.15); }
        .stat:last-child { border-right: 0; }
        footer a { text-decoration: none; }
    </style>
    @stack('styles')
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-film brand-accent"></i> {{ config('app.name') }}
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('film.*') ? 'active' : '' }}" href="{{ route('film.index') }}">Sedang Tayang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
            </ul>
            @auth
                <a href="{{ route('films.index') }}" class="btn btn-warning btn-sm"><i class="bi bi-speedometer2"></i> Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-warning btn-sm"><i class="bi bi-person-circle"></i> Login Admin</a>
            @endauth
        </div>
    </div>
</nav>

<div class="flex-grow-1">
    @yield('content')
</div>

<footer class="bg-dark text-white-50 py-4 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div><i class="bi bi-film brand-accent"></i> <strong class="text-white">{{ config('app.name') }}</strong></div>
        <div class="small">
            <a href="{{ route('home') }}" class="text-white-50 me-3">Beranda</a>
            <a href="{{ route('film.index') }}" class="text-white-50 me-3">Sedang Tayang</a>
            <a href="{{ route('tentang') }}" class="text-white-50 me-3">Tentang Kami</a>
            <a href="{{ route('kontak') }}" class="text-white-50">Kontak</a>
        </div>
        <small>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>