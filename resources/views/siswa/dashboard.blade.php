@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="mb-5">
        <h2 class="fw-bold mb-1">Dashboard Siswa</h2>
    </div>
 <!-- Main Stats Row -->
    <div class="row mb-4">
        <!-- Pengaduan Masuk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-primary text-uppercase mb-1">
                        <small class="font-weight-bold">TOTAL ASPIRASI ANDA</small>
                    </div>
                    <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $total ?? 0 }}</div>
                    <small class="text-muted">Total keseluruhan</small>
                </div>
            </div>
        </div>

        <!-- Pengaduan Selesai -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-success text-uppercase mb-1">
                        <small class="font-weight-bold">ASPIRASI SELESAI</small>
                    </div>
                    <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $selesai ?? 0 }}</div>
                    <small class="text-muted">Sudah ditindaklanjuti</small>
                </div>
            </div>
        </div>

        <!-- Sedang Diproses -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-info text-uppercase mb-1">
                        <small class="font-weight-bold">PENGADUAN PENDING</small>
                    </div>
                    <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $baru ?? 0 }}</div>
                    <small class="text-muted">Pengaduan dalam proses</small>
                </div>
            </div>
        </div>

        <!-- Total Siswa -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-warning text-uppercase mb-1">
                        <small class="font-weight-bold">KELAS ANDA</small>
                    </div>
                    <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $kelas ?? session('siswa_kelas') ?? '-' }}</div>
                    <small class="text-muted">Pengguna terdaftar</small>
                </div>
            </div>
        </div>
    </div>
   
  
   
</div>

<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.15) !important;
    }

    .card-body {
        border-left: 4px solid rgba(255,255,255,0.3);
    }
</style>
@endsection
