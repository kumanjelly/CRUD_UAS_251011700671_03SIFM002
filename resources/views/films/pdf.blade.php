<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Film</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2, p { text-align: center; margin: 0; }
        p { margin-bottom: 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; vertical-align: middle; }
        th { background: #222; color: #fff; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA FILM BIOSKOP</h2>
    <p>Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Film</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Genre</th>
                <th>Sutradara</th>
                <th>Tahun Rilis</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($films as $i => $film)
            <tr>
                <td class="center">{{ $i + 1 }}</td>
                <td class="center">{{ $film->id_film }}</td>
                <td class="center">
                    @if ($film->gambar && file_exists(public_path('uploads/' . $film->gambar)))
                        <img src="{{ public_path('uploads/' . $film->gambar) }}" width="45">
                    @else
                        -
                    @endif
                </td>
                <td>{{ $film->judul }}</td>
                <td>{{ $film->genre }}</td>
                <td>{{ $film->sutradara }}</td>
                <td class="center">{{ $film->tahun_rilis }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="center">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>