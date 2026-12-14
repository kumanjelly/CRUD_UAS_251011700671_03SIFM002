@extends('layouts.public')
@section('title', 'Nonton Film di Bioskop')

@section('content')
@if ($featured->count())
    <div id="carouselFilm" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            @foreach ($featured as $i => $f)
                <button type="button" data-bs-target="#carouselFilm" data-bs-slide-to="{{ $i }}"
                        class="{{ $i === 0 ? 'active' : '' }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach ($featured as $i => $f)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <div class="slide">
                        @if ($f->gambar)
                            <div class="slide-bg" style="background-image:url('{{ asset('storage/' . $f->gambar) }}')"></div>
                        @endif
                        <div class="container">
                            <div class="row align-items-center g-4">
                                <div class="col-md-7 order-2 order-md-1">
                                    <p class="text-uppercase brand-accent fw-semibold mb-2">Sedang Tayang</p>
                                    <h1 class="display-5 fw-bold">{{ $f->judul }}</h1>
                                    <div class="mb-3">
                                        @foreach (array_map('trim', explode(',', $f->genre)) as $g)
                                            <span class="badge bg-warning text-dark">{{ $g }}</span>
                                        @endforeach
                                        <span class="badge bg-light text-dark ms-1">{{ $f->rating_usia }}</span>
                                        <span class="ms-2 small"><i class="bi bi-clock"></i> {{ $f->durasi ? $f->durasi . ' menit' : '-' }}</span>
                                        <span class="ms-2 small"><i class="bi bi-calendar3"></i> {{ $f->tahun_rilis }}</span>
                                    </div>
                                    <p class="text-white-50">
                                        {{ $f->sinopsis ? \Illuminate\Support\Str::limit($f->sinopsis, 160) : 'Sutradara: ' . $f->sutradara }}
                                    </p>
                                    <a href="{{ route('film.detail', $f) }}" class="btn btn-warning btn-lg">
                                        <i class="bi bi-ticket-perforated"></i> Lihat Detail
                                    </a>
                                </div>
                                <div class="col-md-5 order-1 order-md-2 text-center">
                                    @if ($f->gambar)
                                        <img src="{{ asset('storage/' . $f->gambar) }}" class="slide-poster img-fluid" alt="{{ $f->judul }}">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselFilm" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselFilm" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
@else
    <div class="slide text-center justify-content-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Selamat datang di {{ config('app.name') }}</h1>
            <p class="lead">Film akan segera tayang.</p>
        </div>
    </div>
@endif

<section class="bg-dark text-white">
    <div class="container">
        <div class="row text-center py-3">
            <div class="col-4 stat"><div class="fs-3 fw-bold brand-accent">{{ $total['film'] }}</div><small>Film Tayang</small></div>
            <div class="col-4 stat"><div class="fs-3 fw-bold brand-accent">{{ $total['genre'] }}</div><small>Genre</small></div>
            <div class="col-4 stat"><div class="fs-3 fw-bold brand-accent">{{ $total['sutradara'] }}</div><small>Sutradara</small></div>
        </div>
    </div>
</section>

<section class="container py-5">
    <h2 class="text-center fw-bold mb-1">Film Terbaru</h2>
    <p class="text-center text-muted mb-4">Baru saja masuk jadwal tayang.</p>
    <div class="row g-4">
        @forelse ($terbaru as $film)
            @include('partials.film-card', ['film' => $film])
        @empty
            <p class="text-center text-muted">Belum ada data film.</p>
        @endforelse
    </div>
    @if ($total['film'] > 0)
        <div class="text-center mt-4">
            <a href="{{ route('film.index') }}" class="btn btn-outline-dark">Lihat Semua Film &rarr;</a>
        </div>
    @endif
</section>
@endsection