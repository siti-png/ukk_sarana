@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Kategori</h4>

    <form action="{{ route('kategori.store') }}" method="POST">
        @include('kategori._form')
    </form>
</div>
@endsection
