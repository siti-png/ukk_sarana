@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Daftar Aspirasi</h4>

    <!-- Filter Aspirasi -->
    <div class="card mb-3">
        <div class="card-body">
            <h6 class="card-title">Filter Aspirasi</h6>
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Proses" {{ request('status') == 'Proses' ? 'selected' : '' }}>Proses</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id_kategori }}" {{ request('kategori') == $k->id_kategori ? 'selected' : '' }}>{{ $k->ket_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('aspirasi.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tabel Aspirasi -->
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Pelapor</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>Feedback</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($aspirasis as $aspirasi)
            <tr>
                <td>{{ $loop->iteration + ($aspirasis->currentPage()-1)*$aspirasis->perPage() }}</td>
                <td>{{ optional($aspirasi->siswa)->nama ?? '-' }}</td>
                <td>{{ optional($aspirasi->kategori)->ket_kategori ?? '-' }}</td>
                <td>{{ $aspirasi->lokasi ?? '-' }}</td>
                <td>{{ $aspirasi->keterangan ?? '-' }}</td>
                <td>
                    @php
                        $status = $aspirasi->status ?? 'Menunggu';
                        $badgeClass = 'badge badge-warning';
                        if($status == 'Proses') $badgeClass = 'badge badge-info';
                        if($status == 'Selesai') $badgeClass = 'badge badge-success';
                    @endphp
                    <span class="{{ $badgeClass }}">{{ $status }}</span>
                </td>
                <td>{{ $aspirasi->feedback ?? '-' }}</td>
                <td>{{ $aspirasi->created_at ? $aspirasi->created_at->format('d/m/Y') : '-' }}</td>
                <td>
                    <a href="{{ route('aspirasi.show', $aspirasi) }}" class="btn btn-sm btn-info" title="Lihat">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('aspirasi.edit', $aspirasi) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('aspirasi.destroy', $aspirasi) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus aspirasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data aspirasi</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $aspirasis->links() }}
    </div>
</div>
@endsection
