<div class="col-6 col-md-4 col-lg-3 item-film"
     data-genre="{{ $film->genre }}"
     data-status="{{ $film->status }}"
     data-teks="{{ strtolower($film->judul . ' ' . $film->sutradara) }}">
    <div class="card film-card h-100 border-0 shadow-sm">
        <div class="position-relative">
            @if ($film->gambar)
                <img src="{{ asset('storage/' . $film->gambar) }}" class="card-img-top poster" alt="{{ $film->judul }}">
            @else
                <div class="poster bg-secondary d-flex align-items-center justify-content-center text-white">Tanpa Poster</div>
            @endif
            <span class="badge bg-dark position-absolute top-0 end-0 m-2">{{ $film->rating_usia }}</span>
            @if ($film->status === 'akan_tayang')
                <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-2">Segera</span>
            @endif
        </div>
        <div class="card-body">
            @foreach (array_map('trim', explode(',', $film->genre)) as $g)
                <span class="badge bg-primary mb-2">{{ $g }}</span>
            @endforeach
            <h6 class="card-title fw-bold">{{ $film->judul }}</h6>
            <p class="card-text small text-muted mb-0">
                <i class="bi bi-clock"></i> {{ $film->durasi ? $film->durasi . ' menit' : '-' }}<br>
                <i class="bi bi-person-video3"></i> {{ $film->sutradara }}
            </p>
        </div>
        <div class="card-footer bg-white border-0 pt-0 pb-3">
            <a href="{{ route('film.detail', $film) }}" class="btn btn-primary btn-sm w-100">
                <i class="bi bi-ticket-perforated"></i> Lihat Detail
            </a>
        </div>
    </div>
</div>