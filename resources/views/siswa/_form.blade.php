@csrf

<div class="form-group">
    <label for="nama">Nama</label>
    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $siswa->nama ?? '') }}" required>
    @error('nama')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="nis">NIS</label>
    <input type="text" name="nis" id="nis" class="form-control" value="{{ old('nis', $siswa->nis ?? '') }}" required>
    @error('nis')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="kelas">Kelas</label>
    <input type="text" name="kelas" id="kelas" class="form-control" value="{{ old('kelas', $siswa->kelas ?? '') }}">
    @error('kelas')<div class="text-danger">{{ $message }}</div>@enderror
</div>


<button type="submit" class="btn btn-primary">Simpan</button>
