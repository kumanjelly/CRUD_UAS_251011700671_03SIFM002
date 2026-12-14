@extends('layouts.public')
@section('title', 'Kontak')

@section('content')
<div class="page-header text-center">
    <div class="container">
        <h1 class="fw-bold">Kontak</h1>
        <p class="mb-0">Ada pertanyaan? Hubungi kami.</p>
    </div>
</div>

<main class="container py-5">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <i class="bi bi-geo-alt fs-1 text-primary"></i>
                <h6 class="mt-2">Alamat</h6>
                <p class="text-muted small mb-0">Jl. Puspitek Raya No. 10, Serpong, Tangerang Selatan</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <i class="bi bi-clock fs-1 text-primary"></i>
                <h6 class="mt-2">Jam Operasional</h6>
                <p class="text-muted small mb-0">Setiap hari, 10.00 - 23.00 WIB</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <i class="bi bi-telephone fs-1 text-primary"></i>
                <h6 class="mt-2">Hubungi Kami</h6>
                <p class="text-muted small mb-0">(021) 000-0000<br>info@nusacinema.test</p>
            </div>
        </div>
    </div>
</main>
@endsection