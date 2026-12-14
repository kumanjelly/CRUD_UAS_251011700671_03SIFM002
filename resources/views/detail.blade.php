@extends('layouts.public')
@section('title', $film->judul)

@section('content')
<main class="container py-5">
    <div class="card border-0 shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                @if ($film->gambar)
                    <img src="{{ asset('uploads/' . $film->gambar) }}" class="img-fluid rounded-start w-100" alt="{{ $film->judul }}">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100 p-5">Tanpa Poster</div>
                @endif
            </div>
            <div class="col-md-8">
                <div class="card-body p-4 p-lg-5">
                    @foreach (array_map('trim', explode(',', $film->genre)) as $g)
                        <span class="badge bg-primary mb-2">{{ $g }}</span>
                    @endforeach
                    <span class="badge bg-dark mb-2">{{ $film->rating_usia }}</span>
                    @if ($film->status === 'akan_tayang')
                        <span class="badge bg-warning text-dark mb-2">Akan Tayang</span>
                    @endif

                    <h2 class="fw-bold">{{ $film->judul }}</h2>
                    <p class="text-muted">
                        <i class="bi bi-clock"></i> {{ $film->durasi ? $film->durasi . ' menit' : '-' }}
                        &nbsp;&bull;&nbsp;
                        <i class="bi bi-person-video3"></i> {{ $film->sutradara }}
                        &nbsp;&bull;&nbsp;
                        <i class="bi bi-calendar3"></i> {{ $film->tahun_rilis }}
                    </p>
                    <hr>

                    <h5>Sinopsis</h5>
                    @if ($film->sinopsis)
                        <p>{!! nl2br(e($film->sinopsis)) !!}</p>
                    @else
                        <p class="text-muted fst-italic">Sinopsis belum tersedia.</p>
                    @endif

                    @if ($film->status === 'sedang_tayang' && $film->jam_tayang)
                        <h5 class="mt-4">Jam Tayang Hari Ini</h5>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach (array_map('trim', explode(',', $film->jam_tayang)) as $jam)
                                <span class="btn btn-outline-primary">{{ $jam }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-4 d-flex gap-2 flex-wrap">
                        @if ($film->trailer_embed)
                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalTrailer">
                                <i class="bi bi-play-circle"></i> Tonton Trailer
                            </button>
                        @endif
                        <a href="{{ route('film.index') }}" class="btn btn-outline-dark">&larr; Kembali ke daftar film</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

@if ($film->trailer_embed)
<div class="modal fade" id="modalTrailer" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white">{{ $film->judul }} - Trailer</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="frameTrailer" data-src="{{ $film->trailer_embed }}" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('modalTrailer');
    if (modal) {
        const frame = document.getElementById('frameTrailer');
        modal.addEventListener('show.bs.modal', () => frame.src = frame.dataset.src);
        modal.addEventListener('hidden.bs.modal', () => frame.src = '');
    }
</script>
@endpush