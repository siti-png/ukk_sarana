@extends('layouts.app')

@section('content')
<div class="container-fluid">
        <div class="d-flex justify-content-between mb-3">
        <h4>Data Kategori</h4>
        <a href="{{ route('kategori.create') }}" class="btn btn-success"><i class="fas fa-plus me-1"></i>Tambah Kategori</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategoris as $kategori)
            <tr>
                <td>{{ $kategori->id_kategori }}</td>
                <td>{{ $kategori->ket_kategori }}</td>
                <td>
                    <!-- <a href="{{ route('kategori.show', $kategori) }}" class="btn btn-sm btn-info" title="Lihat">
                        <i class="fas fa-eye"></i>
                    </a> -->
                    <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                        <span>Edit</span>
                    </a>
                    <form action="{{ route('kategori.destroy', $kategori) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="Hapus">
                            <i class="fas fa-trash"></i>
                            <span>Hapus</span>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3">Tidak ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $kategoris->links() }}
</div>
@endsection
