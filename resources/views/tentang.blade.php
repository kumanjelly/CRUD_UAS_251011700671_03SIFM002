@extends('layouts.public')
@section('title', 'Tentang Kami')

@section('content')
<div class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Tentang Kami</h1>
        <p class="mb-0">Mengenal {{ config('app.name') }} lebih dekat.</p>
    </div>
</div>

<main class="container py-5">
    <div class="row align-items-center g-5">
        <div class="col-md-6">
            <h3 class="fw-bold">Pengalaman Menonton Terbaik</h3>
            <p class="text-muted">
                {{ config('app.name') }} adalah bioskop yang menghadirkan pengalaman menonton terbaik
                dengan layar lebar, tata suara jernih, dan kursi yang nyaman. Kami menayangkan beragam
                film dari berbagai genre untuk seluruh keluarga.
            </p>
            <p class="text-muted">
                Misi kami sederhana: membuat setiap kunjungan terasa istimewa, dari memilih film
                hingga lampu studio kembali menyala.
            </p>
        </div>
        <div class="col-md-6">
            <div class="row g-3 text-center">
                <div class="col-6"><div class="card border-0 shadow-sm p-4"><i class="bi bi-camera-reels fs-1 text-primary"></i><div class="fw-semibold mt-2">Layar Lebar</div></div></div>
                <div class="col-6"><div class="card border-0 shadow-sm p-4"><i class="bi bi-speaker fs-1 text-primary"></i><div class="fw-semibold mt-2">Suara Jernih</div></div></div>
                <div class="col-6"><div class="card border-0 shadow-sm p-4"><i class="bi bi-person-workspace fs-1 text-primary"></i><div class="fw-semibold mt-2">Kursi Nyaman</div></div></div>
                <div class="col-6"><div class="card border-0 shadow-sm p-4"><i class="bi bi-cup-straw fs-1 text-primary"></i><div class="fw-semibold mt-2">Snack Bar</div></div></div>
            </div>
        </div>
    </div>
</main>
@endsection