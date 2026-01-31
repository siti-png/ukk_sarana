@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h4>Detail Kategori</h4>
        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $kategori->ket_kategori }}</h5>
            <p class="card-text">ID: {{ $kategori->id_kategori }}</p>
        </div>
    </div>
</div>
@endsection
