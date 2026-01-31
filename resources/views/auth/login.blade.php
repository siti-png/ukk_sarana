@extends('layouts.auth')

@section('content')
<style>
    .login-card {
        width: 440px;
        border-radius: 12px;
        overflow: hidden;
    }
    .login-card .card-body { padding: 44px; }
    .login-logo { width:72px;height:72px;object-fit:cover;margin-bottom:12px; }
    .nav-tabs { border-bottom: none; }
    .nav-tabs .nav-item { margin: 0 6px; }
    .nav-tabs .nav-link {
        border: none; background: #f1f3f5; color: #6c757d; padding: 10px 34px; border-radius: 6px;
        font-weight:600;
    }
    .nav-tabs .nav-link.active { background: #0d6efd; color: #fff; box-shadow: 0 6px 18px rgba(13,110,253,.16); }
    .login-btn { background: linear-gradient(180deg,#4b7be6,#365fc4); border: none; padding:12px 24px; border-radius:10px; font-size:18px; }
    .login-title { font-size:26px; font-weight:700; margin-bottom:14px; color:#1f2d3d; }
    .forgot-link { color:#6c75a8; display:block; margin-top:8px; }
    .card.login-card { border: none; }
    .card.login-card { background: #fff; }
    .form-control.form-control-user { height:48px; border-radius:8px; }
    @media (max-width: 576px) { .login-card { width: 92%; padding: 0; } .login-card .card-body { padding:28px; } }
</style>

<div class="d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="card login-card shadow">
        <div class="card-body text-center">
            <img src="{{ asset('sbadmin2/img/smk.png') }}" alt="logo" style="width:72px;height:72px;margin-bottom:12px;" >
            <div class="login-title">Login Sekarang</div>

            <ul class="nav nav-tabs justify-content-center mb-4" id="loginTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="admin-tab" data-toggle="tab" href="#admin" role="tab" aria-controls="admin" aria-selected="true">Admin</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="siswa-tab" data-toggle="tab" href="#siswa" role="tab" aria-controls="siswa" aria-selected="false">Siswa</a>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="admin" role="tabpanel" aria-labelledby="admin-tab">
                    @if($errors->has('admin'))
                        <div class="alert alert-danger">{{ $errors->first('admin') }}</div>
                    @endif
                    <form method="POST" action="{{ route('login.admin') }}">
                        @csrf
                        <div class="form-group">
                            <input type="text" name="username" id="username" class="form-control form-control-user" placeholder="Username" value="{{ old('username') }}" required autocomplete="username">
                        </div>
                        <div class="form-group">
                            <input type="password" name="password" id="password" class="form-control form-control-user" placeholder="Password" required autocomplete="current-password">
                        </div>
                        <button type="submit" class="btn btn-primary login-btn btn-block">Admin</button>
                    </form>
                </div>

                <div class="tab-pane fade" id="siswa" role="tabpanel" aria-labelledby="siswa-tab">
                    @if($errors->has('siswa'))
                        <div class="alert alert-danger">{{ $errors->first('siswa') }}</div>
                    @endif
                    <form method="POST" action="{{ route('login.siswa') }}">
                        @csrf
                        <div class="form-group">
                            <input type="text" name="nis" id="nis" class="form-control form-control-user" placeholder="NIS" value="{{ old('nis') }}" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <select name="kelas" id="kelas" class="form-control form-control-user" required>
                                <option value="">Pilih Kelas</option>
                                <option value="10" {{ old('kelas') == '10' ? 'selected' : '' }}>Kelas 10</option>
                                <option value="11" {{ old('kelas') == '11' ? 'selected' : '' }}>Kelas 11</option>
                                <option value="12" {{ old('kelas') == '12' ? 'selected' : '' }}>Kelas 12</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary login-btn btn-block">Siswa</button>
                    </form>
                </div>
            </div>

            <hr style="margin:18px 0;">
            <a href="#" class="forgot-link">Forgot Password?</a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    (function(){
        // If validation failed, show the corresponding tab
        @if($errors->has('siswa'))
            $('#loginTab a[href="#siswa"]').tab('show');
            setTimeout(function(){ document.getElementById('nis')?.focus(); }, 200);
        @elseif($errors->has('admin'))
            $('#loginTab a[href="#admin"]').tab('show');
            setTimeout(function(){ document.getElementById('username')?.focus(); }, 200);
        @else
            // default: focus username
            setTimeout(function(){ document.getElementById('username')?.focus(); }, 200);
        @endif
    })();
</script>
@endpush
