@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Siswa</h4>

    <form action="{{ route('siswa.store') }}" method="POST">
        @include('siswa._form')
    </form>
</div>
@endsection
