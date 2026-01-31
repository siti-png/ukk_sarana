@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Siswa</h4>

    <form action="{{ route('siswa.update', $siswa) }}" method="POST">
        @method('PUT')
        @include('siswa._form')
    </form>
</div>
@endsection
