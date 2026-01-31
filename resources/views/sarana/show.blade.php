@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h4>Detail Sarana dan Prasarana</h4>
        <a href="{{ route('sarana.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card p-3">
        <p><strong>ID:</strong> {{ $sarana->id }}</p>
        <p><strong>Nama:</strong> {{ $sarana->nama }}</p>
        <div class="mt-3">
            <a href="{{ route('sarana.edit', $sarana) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('sarana.destroy', $sarana) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus sarana ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
