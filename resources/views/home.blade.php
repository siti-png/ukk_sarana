@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Dashboard Admin</h1>
            <p class="text-muted small">Selamat datang, {{ session('admin_username') ?? optional(\App\Models\User::find(session('admin_id')))->name ?? 'Admin' }}</p>
        </div>
        <div>
            <span class="badge badge-primary badge-lg">{{ date('d M Y') }}</span>
        </div>
    </div>

    <!-- Main Stats Row -->
    <div class="row mb-4">
        <!-- Pengaduan Masuk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-primary text-uppercase mb-1">
                        <small class="font-weight-bold">Pengaduan Masuk</small>
                    </div>
                    <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $menunggu ?? 0 }}</div>
                    <small class="text-muted">Menunggu verifikasi</small>
                </div>
            </div>
        </div>

        <!-- Pengaduan Selesai -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-success text-uppercase mb-1">
                        <small class="font-weight-bold">Pengaduan Selesai</small>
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
                        <small class="font-weight-bold">Sedang Diproses</small>
                    </div>
                    <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $proses ?? 0 }}</div>
                    <small class="text-muted">Pengaduan dalam proses</small>
                </div>
            </div>
        </div>

        <!-- Total Siswa -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-warning text-uppercase mb-1">
                        <small class="font-weight-bold">Total Siswa</small>
                    </div>
                    <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $siswaCount ?? 0 }}</div>
                    <small class="text-muted">Pengguna terdaftar</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions removed -->

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pengaduan Terbaru</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover m-0 small">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kategori</th>
                                <th>Pengguna</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengaduans as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ optional($p->kategori)->ket_kategori ?? '-' }}</td>
                                <td>{{ optional($p->siswa)->nama ?? '-' }}</td>
                                <td>{{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}</td>
                                <td>
                                    @php
                                        $st = $p->status ?? 'Menunggu';
                                        $badgeClass = 'badge badge-warning';
                                        if($st == 'Menunggu') $badgeClass = 'badge badge-warning';
                                        if($st == 'Proses') $badgeClass = 'badge badge-info';
                                        if($st == 'Selesai') $badgeClass = 'badge badge-success';
                                    @endphp
                                    <span class="{{ $badgeClass }}">{{ $st }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted">Belum ada pengaduan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('pengaduan.index') }}" class="small text-primary font-weight-bold">Lihat semua pengaduan →</a>
                </div>
            </div>
        </div>

        <!-- Summary Card -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ringkasan Status</h6>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Menunggu Verifikasi</span>
                            <span class="badge badge-pill badge-warning">{{ $menunggu ?? 0 }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $total ? round(($menunggu/$total)*100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Sedang Diproses</span>
                            <span class="badge badge-pill badge-info">{{ $proses ?? 0 }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ $total ? round(($proses/$total)*100) : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>Selesai</span>
                            <span class="badge badge-pill badge-success">{{ $selesai ?? 0 }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $total ? round(($selesai/$total)*100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Information Card removed -->
        </div>
    </div>
</div>

<style>
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }
    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 4px solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }
    .text-primary {
        color: #4e73df !important;
    }
    .text-success {
        color: #1cc88a !important;
    }
    .text-info {
        color: #36b9cc !important;
    }
    .text-warning {
        color: #f6c23e !important;
    }
    .bg-primary {
        background-color: #4e73df !important;
    }
    .btn-outline-primary {
        color: #4e73df !important;
        border-color: #4e73df !important;
    }
    .btn-outline-primary:hover {
        background-color: #4e73df;
        color: white !important;
    }
    .btn-outline-info {
        color: #36b9cc !important;
        border-color: #36b9cc !important;
    }
    .btn-outline-info:hover {
        background-color: #36b9cc;
        color: white !important;
    }
    .btn-outline-warning {
        color: #f6c23e !important;
        border-color: #f6c23e !important;
    }
    .btn-outline-warning:hover {
        background-color: #f6c23e;
        color: white !important;
    }
    .btn-outline-danger {
        color: #e74a3b !important;
        border-color: #e74a3b !important;
    }
    .btn-outline-danger:hover {
        background-color: #e74a3b;
        color: white !important;
    }
    .badge-lg {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
</style>

@endsection
