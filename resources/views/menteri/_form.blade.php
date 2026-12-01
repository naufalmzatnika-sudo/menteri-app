@csrf

<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $menteri->nama ?? '') }}">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir"
           class="form-control @error('tanggal_lahir') is-invalid @enderror"
           value="{{ old('tanggal_lahir', isset($menteri) ? $menteri->tanggal_lahir->format('Y-m-d') : '') }}">
    @error('tanggal_lahir')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Jabatan</label>
    <input type="text" name="jabatan"
           class="form-control @error('jabatan') is-invalid @enderror"
           value="{{ old('jabatan', $menteri->jabatan ?? '') }}">
    @error('jabatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-success">Simpan</button>
<a href="{{ route('menteri.index') }}" class="btn btn-secondary">Batal</a>