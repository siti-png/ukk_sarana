<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ url('/') }}">
        <div class="sidebar-brand-icon">
                <img src="{{ asset('sbadmin2/img/smk.png') }}" alt="Logo" style="width:40px;height:40px;border-radius:6px;object-fit:cover">
        </div>
        <div class="sidebar-brand-text mx-3">Pengaduan Sarana</div>
    </a>

    <hr class="sidebar-divider my-0">

    @if(session('user_type') === 'siswa')
    <!-- Siswa sidebar -->
    <!-- Nav Item - Dashboard (siswa) -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('siswa.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Nav Item - Input Aspirasi -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pengaduan.create') }}">
            <i class="fas fa-fw fa-pen"></i>
            <span>Input Aspirasi</span>
        </a>
    </li>

    <!-- Nav Item - Riwayat Pengaduan -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('pengaduan.index') }}">
            <i class="fas fa-fw fa-history"></i>
            <span>Riwayat Pengaduan</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <!-- Nav Item - Logout (siswa) -->
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>
    @else
    <!-- Admin / default sidebar -->
    <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/home') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Nav Item - Data Siswa -->
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/siswa') }}">
            <i class="fas fa-fw fa-user-graduate"></i>
            <span>Data Siswa</span>
        </a>
    </li>

    <!-- Nav Item - Data Kategori -->
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/kategori') }}">
            <i class="fas fa-fw fa-list"></i>
            <span>Data Kategori</span>
        </a>
    </li>

    <!-- Nav Item - Data Pengaduan -->
    <li class="nav-item">
        <a class="nav-link" href="{{ url('/pengaduan') }}">
            <i class="fas fa-fw fa-exclamation-circle"></i>
            <span>Data Pengaduan</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <!-- Nav Item - Logout -->
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>
    @endif


</ul>