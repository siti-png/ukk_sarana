@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h4>Tambah Sarana dan Prasarana</h4>
        <a href="{{ route('sarana.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <form action="{{ route('sarana.store') }}" method="POST" class="card p-3">
        @csrf
        @include('sarana._form')
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
