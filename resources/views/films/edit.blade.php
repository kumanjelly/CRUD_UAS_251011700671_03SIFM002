@extends('layouts.app')
@section('title', 'Edit Film')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="mb-4">Edit Film</h4>
        <form action="{{ route('films.update', $film) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('films._form')
            <a href="{{ route('films.index') }}" class="btn btn-secondary">Batal</a>
            <button class="btn btn-primary">Perbarui</button>
        </form>
    </div>
</div>
@endsection