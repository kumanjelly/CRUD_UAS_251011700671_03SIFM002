<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $primaryKey = 'id_film';

    protected $fillable = [
    'gambar', 'judul', 'genre', 'sutradara', 'tahun_rilis', 'sinopsis',
    'durasi', 'rating_usia', 'status', 'jam_tayang', 'trailer',
];

public function getTrailerEmbedAttribute(): ?string
{
    if (! $this->trailer) return null;
    preg_match('/(?:v=|youtu\.be\/|embed\/)([\w-]{11})/', $this->trailer, $m);
    return isset($m[1]) ? 'https://www.youtube.com/embed/' . $m[1] : null;
}
}