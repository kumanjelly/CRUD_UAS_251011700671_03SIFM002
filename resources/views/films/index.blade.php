@extends('layouts.app')
@section('title', 'Data Film')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Data Film Bioskop</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('films.pdf') }}" class="btn btn-danger" target="_blank">
    <i class="bi bi-file-earmark-pdf"></i> Export PDF
</a>
                <a href="{{ route('films.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Film</a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabelFilm" class="table table-striped table-bordered align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th>ID Film</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Sutradara</th>
                        <th>Tahun Rilis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($films as $film)
                    <tr>
                        <td>{{ $film->id_film }}</td>
                        <td>
                            @if ($film->gambar)
                                <img src="{{ asset('storage/' . $film->gambar) }}" width="60" class="rounded" alt="{{ $film->judul }}">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $film->judul }}</td>
                        <td>{{ $film->genre }}</td>
                        <td>{{ $film->sutradara }}</td>
                        <td>{{ $film->tahun_rilis }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('films.show', $film) }}" class="btn btn-sm btn-info">Detail</a>
                            <a href="{{ route('films.edit', $film) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('films.destroy', $film) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus film ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#tabelFilm').DataTable({
            order: [[0, 'desc']],
            columnDefs: [{ orderable: false, targets: [1, 6] }]
        });
    });
</script>
@endpush