@extends('layouts.app')
@section('title', 'Detail Film')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-3">
                @if ($film->gambar)
                    <img src="{{ asset('storage/' . $film->gambar) }}" class="img-fluid rounded" alt="{{ $film->judul }}">
                @endif
            </div>
            <div class="col-md-9">
                <h4>{{ $film->judul }}</h4>
                <table class="table table-borderless w-auto">
                    <tr><th>ID Film</th><td>: {{ $film->id_film }}</td></tr>
                    <tr><th>Genre</th><td>: {{ $film->genre }}</td></tr>
                    <tr><th>Sutradara</th><td>: {{ $film->sutradara }}</td></tr>
                    <tr><th>Tahun Rilis</th><td>: {{ $film->tahun_rilis }}</td></tr>
                    <tr><th>Sinopsis</th><td>: {!! nl2br(e($film->sinopsis ?? '-')) !!}</td></tr>
                </table>
                <a href="{{ route('films.index') }}" class="btn btn-secondary">Kembali</a>
                <a href="{{ route('films.edit', $film) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
</div>
@endsection