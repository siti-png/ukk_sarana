@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="mb-4">
        <a href="{{ route('pengaduan.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Detail Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="mb-1 font-weight-bold">{{ $pengaduan->judul }}</h5>
                            <p class="mb-0 small">
                                <span class="badge badge-light text-primary">{{ optional($pengaduan->kategori)->ket_kategori ?? '-' }}</span>
                            </p>
                        </div>
                        @php
                            $st = $pengaduan->status ?? 'Menunggu';
                            $badgeClass = 'badge badge-warning';
                            if($st == 'Menunggu') $badgeClass = 'badge badge-warning';
                            if($st == 'Proses') $badgeClass = 'badge badge-info';
                            if($st == 'Selesai') $badgeClass = 'badge badge-success';
                        @endphp
                        <span class="{{ $badgeClass }}">{{ $st }}</span>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Description -->
                    <div class="mb-4">
                        <h6 class="text-muted text-uppercase mb-2">
                            <small class="font-weight-bold">Deskripsi Pengaduan</small>
                        </h6>
                        <p class="text-dark" style="line-height: 1.6;">{{ $pengaduan->isi }}</p>
                    </div>

                    <!-- Gambar -->
                    @if($pengaduan->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($pengaduan->gambar))
                        <div class="mb-4">
                            <h6 class="text-muted text-uppercase mb-2">
                                <small class="font-weight-bold">Bukti Gambar</small>
                            </h6>
                            <div class="card border">
                                <a href="{{ asset('storage/' . $pengaduan->gambar) }}" target="_blank" onclick="event.stopPropagation()">
                                    <img src="{{ asset('storage/' . $pengaduan->gambar) }}" alt="Gambar Pengaduan" class="img-fluid w-100" style="max-height: 400px; object-fit: cover; cursor: pointer;" />
                                </a>
                            </div>
                            <small class="text-muted mt-2 d-block">Klik gambar untuk melihat ukuran penuh</small>
                        </div>
                    @elseif($pengaduan->gambar)
                        <div class="mb-4">
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Gambar terdaftar tetapi file tidak ditemukan di storage.
                                <br>
                                <small class="d-block mt-2">Path tersimpan: <code>{{ $pengaduan->gambar }}</code></small>
                                <a href="{{ asset('storage/' . $pengaduan->gambar) }}" target="_blank" onclick="event.stopPropagation()" class="small">Coba buka langsung</a>
                            </div>
                        </div>
                    @else
                        <div class="mb-4">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                Tidak ada gambar bukti untuk pengaduan ini
                            </div>
                        </div>
                    @endif

                    <hr>

                    <!-- Action Buttons -->
                    <div class="pt-2">
                        @if(session('user_type') === 'siswa' && session('siswa_id') == $pengaduan->siswa_id)
                            <a href="{{ route('pengaduan.edit', $pengaduan) }}" class="btn btn-warning">
                                <i class="fas fa-edit mr-2"></i>Edit Pengaduan
                            </a>
                            <form action="{{ route('pengaduan.destroy', $pengaduan) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus pengaduan ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger">
                                    <i class="fas fa-trash mr-2"></i>Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="col-lg-4">
            <!-- Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-info text-white">
                    <h6 class="m-0 font-weight-bold">Informasi Pengaduan</h6>
                </div>
                <div class="card-body small">
                    <!-- ID Pengaduan dihapus -->

                    <!-- Kategori -->
                    <div class="mb-3 pb-3 border-bottom">
                        <p class="text-muted mb-1">
                            <small class="font-weight-bold">Kategori</small>
                        </p>
                        <p class="mb-0">
                            <span class="badge badge-primary">{{ optional($pengaduan->kategori)->ket_kategori ?? '-' }}</span>
                        </p>
                    </div>

                    <!-- Status -->
                    <div class="mb-3 pb-3 border-bottom">
                        <p class="text-muted mb-1">
                            <small class="font-weight-bold">Status Saat Ini</small>
                        </p>
                        <p class="mb-0">
                            @php
                                $statusText = $pengaduan->status ?? 'Menunggu';
                                $statusDesc = '';
                                if($pengaduan->status == 'Menunggu') $statusDesc = 'Baru diterima sistem';
                                elseif($pengaduan->status == 'Proses') $statusDesc = 'Sedang ditindaklanjuti';
                                elseif($pengaduan->status == 'Selesai') $statusDesc = 'Telah selesai ditangani';
                            @endphp
                            <span class="{{ $badgeClass }} mr-2">{{ $statusText }}</span>
                            <br>
                            <small class="text-muted d-block mt-1">{{ $statusDesc }}</small>
                        </p>
                    </div>

                    <!-- Tanggal -->
                    <div class="mb-3 pb-3 border-bottom">
                        <p class="text-muted mb-1">
                            <small class="font-weight-bold">Tanggal Dibuat</small>
                        </p>
                        <p class="mb-0">
                            @if($pengaduan->created_at)
                                @if(is_string($pengaduan->created_at))
                                    {{ \Carbon\Carbon::parse($pengaduan->created_at)->format('d M Y - H:i') }}
                                    <br>
                                    <small class="text-muted d-block">{{ \Carbon\Carbon::parse($pengaduan->created_at)->diffForHumans() }}</small>
                                @else
                                    {{ $pengaduan->created_at->format('d M Y - H:i') }}
                                    <br>
                                    <small class="text-muted d-block">{{ $pengaduan->created_at->diffForHumans() }}</small>
                                @endif
                            @else
                                -
                            @endif
                        </p>
                    </div>

                    <!-- Diupdate -->
                    <div class="mb-3 pb-3 border-bottom">
                        <p class="text-muted mb-1">
                            <small class="font-weight-bold">Terakhir Diubah</small>
                        </p>
                        <p class="mb-0">
                            @if($pengaduan->updated_at)
                                @if(is_string($pengaduan->updated_at))
                                    {{ \Carbon\Carbon::parse($pengaduan->updated_at)->format('d M Y - H:i') }}
                                    <br>
                                    <small class="text-muted d-block">{{ \Carbon\Carbon::parse($pengaduan->updated_at)->diffForHumans() }}</small>
                                @else
                                    {{ $pengaduan->updated_at->format('d M Y - H:i') }}
                                    <br>
                                    <small class="text-muted d-block">{{ $pengaduan->updated_at->diffForHumans() }}</small>
                                @endif
                            @else
                                -
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pelapor Card -->
            <div class="card shadow">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold">Data Pelapor</h6>
                </div>
                <div class="card-body small">
                    <!-- Nama Siswa -->
                    <div class="mb-3 pb-3 border-bottom">
                        <p class="text-muted mb-1">
                            <small class="font-weight-bold">Nama Siswa</small>
                        </p>
                        <p class="mb-0 font-weight-bold">
                            {{ optional($pengaduan->siswa)->nama ?? '-' }}
                        </p>
                    </div>

                    <!-- NIS -->
                    <div class="mb-3 pb-3 border-bottom">
                        <p class="text-muted mb-1">
                            <small class="font-weight-bold">Nomor Induk Siswa (NIS)</small>
                        </p>
                        <p class="mb-0">
                            <code class="bg-light p-1 rounded">{{ optional($pengaduan->siswa)->nis ?? '-' }}</code>
                        </p>
                    </div>

                    <!-- Kelas -->
                    <div class="mb-3">
                        <p class="text-muted mb-1">
                            <small class="font-weight-bold">Kelas</small>
                        </p>
                        <p class="mb-0">
                            <span class="badge badge-secondary">{{ optional($pengaduan->siswa)->kelas ?? '-' }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary { background-color: #4e73df !important; }
    .bg-info { background-color: #36b9cc !important; }
    .bg-success { background-color: #1cc88a !important; }
    .text-primary { color: #4e73df !important; }
    .badge-primary { background-color: #4e73df !important; }
    .badge-secondary { background-color: #6c757d !important; }
    .badge-light { background-color: #f8f9fa !important; }
</style>

@endsection
