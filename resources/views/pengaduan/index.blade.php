@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(session('user_type') === 'siswa')
        <!-- Siswa View -->
        <div class="mb-4">
            <h3 class="mb-2">Riwayat Aspirasi</h3>
            <p class="text-muted">Daftar Aspirasi Anda</p>
        </div>

        @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 15%;">Tanggal</th>
                            <th style="width: 15%;">Kategori</th>
                            <th style="width: 20%;">Lokasi</th>
                            <th style="width: 20%;">Keterangan</th>
                            <th style="width: 10%;">Status</th>
                            <th style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengaduans as $p)
                        <tr>
                            <td>{{ $loop->iteration + ($pengaduans->currentPage()-1)*$pengaduans->perPage() }}</td>
                            <td>
                                @if($p->created_at)
                                    @if(!is_string($p->created_at))
                                        {{ $p->created_at->format('d/m/Y') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y') }}
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ optional($p->kategori)->ket_kategori ?? '-' }}</td>
                            <td>{{ $p->lokasi ?? '-' }}</td>
                            <td>
                                <small>{{ Str::limit($p->isi ?? '', 40) }}</small>
                            </td>
                            <td>
                                @php
                                    $st = $p->status ?? 'Menunggu';
                                    $badgeClass = 'badge';
                                    if($st == 'Menunggu') $badgeClass .= ' bg-warning text-dark';
                                    elseif($st == 'Proses') $badgeClass .= ' bg-info';
                                    elseif($st == 'Selesai') $badgeClass .= ' bg-success';
                                @endphp
                                <span class="{{ $badgeClass }}">{{ $st }}</span>
                            </td>
                            <td>
                                <a href="{{ route('pengaduan.show', $p) }}" class="btn btn-sm btn-info" title="Lihat"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('pengaduan.edit', $p) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('pengaduan.destroy', $p) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus aspirasi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada aspirasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-4 mb-4">
            <a href="{{ route('pengaduan.create') }}" class="btn btn-primary btn-lg"><i class="fas fa-plus me-2"></i>Buat Aspirasi Baru</a>
        </div>

        <div class="d-flex justify-content-center">
            {{ $pengaduans->links() }}
        </div>

    @else
        <!-- Admin View -->
        <h4>Daftar Pengaduan</h4>

        <form method="GET" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <label>Siswa</label>
                    <select name="siswa" class="form-control">
                        <option value="">Semua</option>
                        @foreach($siswas as $s)
                            <option value="{{ $s->id }}" {{ request('siswa') == $s->id ? 'selected' : '' }}>{{ $s->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="">Semua</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id_kategori }}" {{ request('kategori') == $k->id_kategori ? 'selected' : '' }}>{{ $k->ket_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Urutkan</label>
                    <select name="sort" class="form-control">
                        <option value="desc" {{ request('sort','desc') == 'desc' ? 'selected' : '' }}>Terbaru</option>
                        <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Terlama</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end mt-2">
                    <div class="d-flex w-100" style="gap: .5rem;">
                        <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                        <a href="{{ url()->current() }}" class="btn btn-secondary flex-fill">Reset</a>
                    </div>
                </div>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelapor</th>
                    <th> Katagori</th>
                    <th>Lokasi</th>
                    <th>Keterangan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $p)
                <tr>
                    <td>{{ $loop->iteration + ($pengaduans->currentPage()-1)*$pengaduans->perPage() }}</td>
                    <td>{{ optional($p->siswa)->nama ?? '-' }}</td>
                    <td>{{ optional($p->kategori)->ket_kategori ?? '-' }}</td>
                    <td>{{ $p->lokasi ?? '-' }}</td>
                    <td><small>{{ Str::limit($p->isi ?? '', 40) }}</small></td>
                    <td>
                        @php
                            $st = $p->status ?? 'Menunggu';
                            $badgeClass = 'badge';
                            if($st == 'Menunggu') $badgeClass .= ' bg-warning text-dark';
                            elseif($st == 'Proses') $badgeClass .= ' bg-info';
                            elseif($st == 'Selesai') $badgeClass .= ' bg-success';
                        @endphp
                        <span class="{{ $badgeClass }}">{{ $st }}</span>
                    </td>
                    <td>{{ $p->created_at && !is_string($p->created_at) ? $p->created_at->format('d M Y') : (is_string($p->created_at) && $p->created_at ? \Carbon\Carbon::parse($p->created_at)->format('d M Y') : '-') }}</td>
                    <td>
                        <a href="{{ route('pengaduan.show', $p) }}" class="btn btn-sm btn-info" title="Lihat"><i class="fas fa-eye"></i></a>
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-bs-toggle="dropdown" data-toggle="dropdown" aria-expanded="false" title="Ubah Status">
                                <i class="fas fa-cog"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ route('pengaduan.updateStatus', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Menunggu">
                                        <button type="submit" class="dropdown-item">Menunggu</button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('pengaduan.updateStatus', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Proses">
                                        <button type="submit" class="dropdown-item">Proses</button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('pengaduan.updateStatus', $p) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Selesai">
                                        <button type="submit" class="dropdown-item">Selesai</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        <form action="{{ route('pengaduan.destroy', $p) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus pengaduan ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8">Tidak ada pengaduan.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $pengaduans->links() }}
    @endif
</div>
@endsection
