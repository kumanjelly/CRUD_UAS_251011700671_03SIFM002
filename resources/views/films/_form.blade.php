@php $film = $film ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" value="{{ old('judul', $film->judul ?? '') }}"
           class="form-control @error('judul') is-invalid @enderror">
    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Genre</label>
        <input type="text" name="genre" value="{{ old('genre', $film->genre ?? '') }}"
               class="form-control @error('genre') is-invalid @enderror">
        @error('genre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Sutradara</label>
        <input type="text" name="sutradara" value="{{ old('sutradara', $film->sutradara ?? '') }}"
               class="form-control @error('sutradara') is-invalid @enderror">
        @error('sutradara') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Tahun Rilis</label>
    <input type="number" name="tahun_rilis" value="{{ old('tahun_rilis', $film->tahun_rilis ?? '') }}"
           class="form-control @error('tahun_rilis') is-invalid @enderror">
    @error('tahun_rilis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Sinopsis</label>
    <textarea name="sinopsis" rows="5"
              class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis', $film->sinopsis ?? '') }}</textarea>
    @error('sinopsis') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Durasi (menit)</label>
        <input type="number" name="durasi" value="{{ old('durasi', $film->durasi ?? '') }}"
               class="form-control @error('durasi') is-invalid @enderror">
        @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Rating Usia</label>
        <select name="rating_usia" class="form-select @error('rating_usia') is-invalid @enderror">
            @foreach (['SU', '13+', '17+', '21+'] as $r)
                <option value="{{ $r }}" @selected(old('rating_usia', $film->rating_usia ?? 'SU') === $r)>{{ $r }}</option>
            @endforeach
        </select>
        @error('rating_usia') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            <option value="sedang_tayang" @selected(old('status', $film->status ?? '') === 'sedang_tayang')>Sedang Tayang</option>
            <option value="akan_tayang" @selected(old('status', $film->status ?? '') === 'akan_tayang')>Akan Tayang</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Tayang <small class="text-muted">(pisahkan koma)</small></label>
        <input type="text" name="jam_tayang" placeholder="12:30, 15:00, 19:30"
               value="{{ old('jam_tayang', $film->jam_tayang ?? '') }}"
               class="form-control @error('jam_tayang') is-invalid @enderror">
        @error('jam_tayang') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Link Trailer YouTube</label>
        <input type="text" name="trailer" placeholder="https://www.youtube.com/watch?v=..."
               value="{{ old('trailer', $film->trailer ?? '') }}"
               class="form-control @error('trailer') is-invalid @enderror">
        @error('trailer') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Gambar (poster)</label>
    @if ($film && $film->gambar)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $film->gambar) }}" width="120" class="rounded">
            <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
        </div>
    @endif
    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>