@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h4>Data Sarana dan Prasarana</h4>
        <a href="{{ route('sarana.create') }}" class="btn btn-success"><i class="fas fa-plus me-1"></i>Tambah Sarana</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sarana</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($saranas as $sarana)
            <tr>
                <td>{{ $sarana->id }}</td>
                <td>{{ $sarana->nama }}</td>
                <td>
                    <a href="{{ route('sarana.show', $sarana) }}" class="btn btn-sm btn-info" title="Lihat">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('sarana.edit', $sarana) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('sarana.destroy', $sarana) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus sarana ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3">Tidak ada sarana dan prasarana.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $saranas->links() }}
</div>
@endsection
