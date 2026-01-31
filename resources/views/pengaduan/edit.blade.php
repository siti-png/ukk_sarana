@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Pengaduan</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengaduan.update', $pengaduan) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Kategori</label>
            <select name="id_kategori" class="form-control" required>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id_kategori }}" {{ $pengaduan->id_kategori == $k->id_kategori ? 'selected' : '' }}>{{ $k->ket_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $pengaduan->lokasi) }}">
        </div>

        <div class="form-group">
            <label>Keterangan Aspirasi</label>
            <textarea name="isi" class="form-control" rows="5" required>{{ old('isi', $pengaduan->isi) }}</textarea>
        </div>

        <div class="form-group">
            <label>Gambar (opsional)</label>
            @if($pengaduan->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $pengaduan->gambar) }}" alt="Gambar" style="max-width:200px">
                </div>
            @endif
            <div class="custom-file">
                <input type="file" name="gambar" class="custom-file-input" id="gambarEditInput" accept="image/*" lang="id">
                <label class="custom-file-label" for="gambarEditInput">Pilih Gambar...</label>
            </div>
            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti gambar</small>
        </div>

        <button class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<style>
    /* Override Bootstrap's Browse text and ensure high specificity */
    .custom-file .custom-file-label::after {
        content: "Pilih Gambar" !important;
    }
</style>

<script>
    document.getElementById('gambarEditInput').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Pilih Gambar...';
        document.querySelector('.custom-file-label').textContent = fileName;
    });
</script>
@endsection
