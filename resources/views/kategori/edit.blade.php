@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Kategori</h4>

    <form action="{{ route('kategori.update', $kategori) }}" method="POST">
        @method('PUT')
        @include('kategori._form')
    </form>
</div>
@endsection
