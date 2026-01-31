@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h4>Detail Aspirasi</h4>
        <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <p><strong>Nama Pelapor:</strong> {{ optional($aspirasi->siswa)->nama ?? '-' }}</p>
            <p><strong>Kategori:</strong> {{ optional($aspirasi->kategori)->ket_kategori ?? '-' }}</p>
            <p><strong>Lokasi:</strong> {{ $aspirasi->lokasi ?? '-' }}</p>
            <p><strong>Keterangan:</strong> {{ $aspirasi->keterangan ?? '-' }}</p>
            <p><strong>Status:</strong> <span class="badge badge-{{ $aspirasi->status == 'Selesai' ? 'success' : ($aspirasi->status == 'Proses' ? 'info' : 'warning') }}">{{ $aspirasi->status ?? 'Menunggu' }}</span></p>
            <p><strong>Feedback:</strong> {{ $aspirasi->feedback ?? '-' }}</p>
            <p><strong>Tanggal Dibuat:</strong> {{ $aspirasi->created_at ? $aspirasi->created_at->format('d/m/Y H:i') : '-' }}</p>

            <div class="mt-3">
                <a href="{{ route('aspirasi.edit', $aspirasi) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('aspirasi.destroy', $aspirasi) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus aspirasi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
