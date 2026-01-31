@extends('layouts.app')

@section('content')
<div class="container">
        <div class="d-flex justify-content-between mb-3">
        <h4>Data Siswa</h4>
        <a href="{{ route('siswa.create') }}" class="btn btn-success"><i class="fas fa-plus me-1"></i>Tambah Siswa</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $siswa)
            <tr>
                <td>{{ $loop->iteration + ($siswas->currentPage()-1)*$siswas->perPage() }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->nis }}</td>
                <td>{{ $siswa->kelas ?? '-' }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('siswa.destroy', $siswa) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus siswa ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5">Tidak ada data siswa.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $siswas->links() }}
</div>
@endsection
