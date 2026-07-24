@extends('layouts.app')

@section('content')
    <div class="login-page">
        <div class="login-panel row bg-white">
            <div class="col-lg-5 login-aside d-none d-lg-flex flex-column justify-content-between p-5">
                <div>
                    <small class="text-uppercase fw-semibold" style="letter-spacing:.18em; opacity:.85;">Portal Admin</small>
                    <h2 class="fw-bold mt-3">Dashboard Pengelolaan <br>UNIMA</h2>
                    <p class="small mt-3 mb-0">Masuk untuk memperbarui informasi kegiatan, berita kampus, dan pengumuman resmi.</p>
                </div>
                <div class="small">Kelola konten digital kampus dengan cepat, rapi, dan aman.</div>
            </div>
            <div class="col-lg-7 p-5">
                <div class="px-4 py-4">
                    <h4 class="fw-bold mb-2">Masuk sebagai Admin</h4>
                    <p class="text-muted mb-4">Gunakan akun admin untuk mengelola kegiatan dan berita kampus.</p>

                    @if($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Masuk Sekarang</button>
                    </form>

                    <div class="alert alert-secondary mt-4 small mb-0">
                        Demo login: <strong>admin</strong> / <strong>password</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
