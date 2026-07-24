@extends('layouts.app')

@section('content')
    <div class="admin-dashboard d-flex min-vh-100 bg-light">
        @include('admin.partials.sidebar')

        <main class="flex-fill p-4">
            <div class="d-flex flex-column gap-4">
                <div class="admin-topbar bg-white rounded-4 shadow-sm p-4 d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <h2 class="fw-bold mb-1">{{ $mode === 'create' ? 'Tambah Pengguna' : 'Edit Pengguna' }}</h2>
                        <p class="text-muted mb-0">{{ $mode === 'create' ? 'Tambahkan akun pengguna baru untuk admin sistem.' : 'Perbarui detail akun pengguna.' }}</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kembali ke Pengguna</a>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger rounded-4 shadow-sm">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <form action="{{ $mode === 'create' ? route('admin.users.store') : route('admin.users.update', $user) }}" method="POST">
                            @csrf
                            @if($mode === 'edit')
                                @method('PUT')
                            @endif

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Role</label>
                                    <select name="role" class="form-select" required>
                                        @foreach(['admin', 'editor', 'viewer'] as $roleOption)
                                            <option value="{{ $roleOption }}" {{ old('role', $user->role) === $roleOption ? 'selected' : '' }}>{{ ucfirst($roleOption) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3 mt-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" {{ $mode === 'create' ? 'required' : '' }}>
                                @if($mode === 'edit')
                                    <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                                @endif
                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <button type="submit" class="btn btn-primary">{{ $mode === 'create' ? 'Tambah Pengguna' : 'Simpan Perubahan' }}</button>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
