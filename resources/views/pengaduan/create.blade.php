@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Input Aspirasi</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Kategori</label>
            <select name="id_kategori" class="form-control" required>
                <option value="">Pilih Kategori</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id_kategori }}">{{ $k->ket_kategori }}</option>
                @endforeach
            </select>
            @error('id_kategori')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" class="form-control" placeholder="Masukkan lokasi kejadian..." value="{{ old('lokasi') }}">
            @error('lokasi')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        
        <div class="form-group">
            <label>Keterangan Aspirasi</label>
            <textarea name="isi" class="form-control" rows="5" placeholder="Jelaskan aspirasi atau pengaduan Anda secara detail..." required>{{ old('isi') }}</textarea>
            @error('isi')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Upload Gambar (Opsional)</label>
            <div class="custom-file">
                <input type="file" name="gambar" class="custom-file-input" id="gambarInput" accept="image/*" lang="id">
                <label class="custom-file-label" for="gambarInput">Pilih Gambar...</label>
            </div>
            @error('gambar')<div class="text-danger">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-1"></i>Kirim Aspirasi</button>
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
    document.getElementById('gambarInput').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Pilih Gambar...';
        document.querySelector('.custom-file-label').textContent = fileName;
    });
</script>
    </form>
</div>
@endsection
