@extends('layouts.public')
@section('title', 'Sedang Tayang')

@section('content')
<div class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Film Bioskop</h1>
        <p class="mb-4">Cari film berdasarkan judul, genre, atau sutradara.</p>
        <div class="row justify-content-center">
            <div class="col-md-7">
                <input type="text" id="cari" class="form-control form-control-lg" placeholder="Cari judul atau sutradara...">
            </div>
        </div>
    </div>
</div>

<main class="container py-5">
    <ul class="nav nav-pills justify-content-center mb-3">
        <li class="nav-item"><button class="nav-link active tab-status" data-status="sedang_tayang">Sedang Tayang</button></li>
        <li class="nav-item"><button class="nav-link tab-status" data-status="akan_tayang">Akan Tayang</button></li>
    </ul>

    <div class="d-flex flex-wrap gap-2 justify-content-center mb-4">
        <button class="btn btn-dark btn-sm filter-genre active" data-genre="">Semua</button>
        @foreach ($genres as $g)
            <button class="btn btn-outline-dark btn-sm filter-genre" data-genre="{{ $g }}">{{ $g }}</button>
        @endforeach
    </div>

    <div class="row g-4">
        @foreach ($films as $film)
            @include('partials.film-card', ['film' => $film])
        @endforeach
    </div>
    <p id="kosong" class="text-center text-muted d-none">Film tidak ditemukan.</p>
</main>
@endsection

@push('scripts')
<script>
    const cari = document.getElementById('cari');
    const items = document.querySelectorAll('.item-film');
    const kosong = document.getElementById('kosong');
    const tombolGenre = document.querySelectorAll('.filter-genre');
    const tabStatus = document.querySelectorAll('.tab-status');
    let genreAktif = '';
    let statusAktif = 'sedang_tayang';

    function terapkanFilter() {
        const kata = cari.value.toLowerCase();
        let tampil = 0;
        items.forEach(el => {
            const daftarGenre = el.dataset.genre.split(',').map(s => s.trim());
            const cocok = el.dataset.teks.includes(kata)
                && el.dataset.status === statusAktif
                && (genreAktif === '' || daftarGenre.includes(genreAktif));
            el.classList.toggle('d-none', !cocok);
            if (cocok) tampil++;
        });
        kosong.classList.toggle('d-none', tampil > 0);
    }

    cari.addEventListener('input', terapkanFilter);

    tombolGenre.forEach(btn => btn.addEventListener('click', () => {
        genreAktif = btn.dataset.genre;
        tombolGenre.forEach(b => {
            const aktif = b === btn;
            b.classList.toggle('active', aktif);
            b.classList.toggle('btn-dark', aktif);
            b.classList.toggle('btn-outline-dark', !aktif);
        });
        terapkanFilter();
    }));

    tabStatus.forEach(btn => btn.addEventListener('click', () => {
        statusAktif = btn.dataset.status;
        tabStatus.forEach(b => b.classList.toggle('active', b === btn));
        terapkanFilter();
    }));

    terapkanFilter();
</script>
@endpush