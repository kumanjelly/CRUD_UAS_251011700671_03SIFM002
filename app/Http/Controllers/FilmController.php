<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    private function rules(bool $isUpdate = false): array
    {
        return [
            'judul'       => 'required|string|max:255',
            'genre'       => 'required|string|max:100',
            'sutradara'   => 'required|string|max:255',
            'tahun_rilis' => 'required|integer|digits:4|min:1900|max:' . date('Y'),
            'sinopsis'    => 'nullable|string|max:3000',
            'durasi'      => 'nullable|integer|min:1|max:600',
            'rating_usia' => 'required|in:SU,13+,17+,21+',
            'status'      => 'required|in:sedang_tayang,akan_tayang',
            'jam_tayang'  => 'nullable|string|max:100',
            'trailer'     => 'nullable|url|max:255',
            'gambar'      => ($isUpdate ? 'nullable' : 'required') . '|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function index()
    {
        $films = Film::latest('id_film')->get();
        return view('films.index', compact('films'));
    }

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $data['gambar'] = $request->file('gambar')->store('films', 'public');

        Film::create($data);

        return redirect()->route('films.index')
            ->with('success', 'Data film berhasil ditambahkan.');
    }

    public function show(Film $film)
    {
        return view('films.show', compact('film'));
    }

    public function edit(Film $film)
    {
        return view('films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $data = $request->validate($this->rules(true));

        if ($request->hasFile('gambar')) {
            if ($film->gambar) {
                Storage::disk('public')->delete($film->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('films', 'public');
        }

        $film->update($data);

        return redirect()->route('films.index')
            ->with('success', 'Data film berhasil diperbarui.');
    }

    public function destroy(Film $film)
    {
        if ($film->gambar) {
            Storage::disk('public')->delete($film->gambar);
        }

        $film->delete();

        return redirect()->route('films.index')
            ->with('success', 'Data film berhasil dihapus.');
    }

    public function exportPdf()
    {
        $films = Film::orderBy('id_film')->get();

        $pdf = Pdf::loadView('films.pdf', compact('films'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-data-film.pdf');
    }
}