<?php

namespace App\Http\Controllers;

use App\Models\Film;

class HomeController extends Controller
{
    public function index()
    {
        $films    = Film::where('status', 'sedang_tayang')->latest('id_film')->get();
        $featured = $films->take(5);
        $terbaru  = $films->take(4);
        $total    = [
            'film'      => $films->count(),
            'genre'     => $this->daftarGenre($films)->count(),
            'sutradara' => $films->pluck('sutradara')->unique()->count(),
        ];

        return view('home', compact('featured', 'terbaru', 'total'));
    }

    public function film()
    {
        // Semua film (sedang & akan tayang), dipisah oleh tab di halaman
        $films  = Film::latest('id_film')->get();
        $genres = $this->daftarGenre($films);

        return view('film', compact('films', 'genres'));
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function show(Film $film)
    {
        return view('detail', compact('film'));
    }

    private function daftarGenre($films)
    {
        return $films->pluck('genre')
            ->flatMap(fn ($g) => array_map('trim', explode(',', $g)))
            ->unique()->sort()->values();
    }
}