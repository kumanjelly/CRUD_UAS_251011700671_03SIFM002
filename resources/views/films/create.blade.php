@extends('layouts.app')
@section('title', 'Tambah Film')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-4">Tambah Film</h4>
        <form action="{{ route('films.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('films._form')
            <a href="{{ route('films.index') }}" class="btn btn-secondary">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection