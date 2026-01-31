@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Konfirmasi Logout</div>

                <div class="card-body">
                    <p>Apakah Anda yakin ingin keluar dari aplikasi?</p>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <div class="d-flex justify-content-between">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-danger">Logout</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
